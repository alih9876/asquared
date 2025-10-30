<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Botble\RealEstate\Models\ProjectSite;
use Botble\RealEstate\Models\Template;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\DubaiLocations;
// use Slug;
use Botble\Slug\Models\Slug;

class DeployProjectSite implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $siteId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $siteId)
    {
        $this->siteId = $siteId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Re-fetch the site; if missing, nothing to do.
        $site = ProjectSite::find($this->siteId);
        if (!$site) {
            Log::warning("DeployProjectSite job: ProjectSite #{$this->siteId} not found.");
            return;
        }

        DB::beginTransaction();
        try {
            $template = Template::findOrFail($site->template_id);
            $templateRoot = base_path("public/{$template->directory}");
            $envFile = $templateRoot . '/.env';
          
            // For BASE_URL, pick slug depending on site type
            if ($site->site_type == 0 && $site->project_id) {
                $project = Project::findOrFail($site->project_id);
                $slug = Slug::where('reference_id', $project->id)
                    ->where('reference_type', 'Botble\RealEstate\Models\Project')
                    ->where('prefix', 'projects')
                    ->value('key');
            } else {
                $community = DubaiLocations::findOrFail($site->dubai_location_id);
                $slug = Slug::where('reference_id', $community->id)
                    ->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                    ->where('prefix', 'communities')
                    ->value('key');
            }
            $slug = $slug ?? ($site->site_type == 0 ? $site->project_id : $site->dubai_location_id);
            $baseUrl = config('app.url') . '/api/project_site/' . $site->template_id . '/' . $slug;
            $line = "VITE_BASE_URL={$baseUrl}";

          
            // Create or update .env
            if (!File::exists($envFile)) {
                $content = <<<ENV
# For Templates
VITE_API_BASE_URL=https://acrm.asquared.ae/api/project_site/

# For Live APIs
VITE_API_LIVE=https://acrm.asquared.ae/api/

VITE_BASE_URL={$baseUrl}
ENV;
                $bytesWritten = File::put($envFile, $content);
             
                if ($bytesWritten === false) {
                    Log::error("Failed to create .env file at: {$envFile}");
                    throw new \Exception("Failed to create .env file at: {$envFile}");
                }
                Log::info("Created new .env file with VITE_BASE_URL: {$line}");
            } else {
                $contents = File::get($envFile);
                // Remove existing BASE_URL if present
                $contents = preg_replace('/^VITE_BASE_URL=.*$/m', '', $contents);
                // Ensure we have exactly two newlines before adding BASE_URL
                $contents = trim($contents) . PHP_EOL . PHP_EOL . "VITE_BASE_URL={$baseUrl}" . PHP_EOL;

                // Ensure VITE_API_* variables are present
                if (!Str::contains($contents, 'VITE_API_BASE_URL=')) {
                    $contents = "# For Templates\nVITE_API_BASE_URL=https://acrm.asquared.ae/api/project_site/\n\n" . $contents;
                }
                if (!Str::contains($contents, 'VITE_API_LIVE=')) {
                    $contents = "# For Live APIs\nVITE_API_LIVE=https://acrm.asquared.ae/api/\n\n" . $contents;
                }
                $bytesWritten = File::put($envFile, $contents);
                if ($bytesWritten === false) {
                    Log::error("Failed to update .env file at: {$envFile}");
                    throw new \Exception("Failed to update .env file at: {$envFile}");
                }
                Log::info("Updated .env file with: {$line}");
            }

            // verify
            $updatedContents = File::get($envFile);
            if (!Str::contains($updatedContents, $line)) {
                Log::error("Verification failed: VITE_BASE_URL not found in .env after update.");
                throw new \Exception("Verification failed: VITE_BASE_URL not found in .env after update.");
            }
            else{
                Log::info("Verification success: VITE_BASE_URL found in .env after update.");
                Log::info("Updated Env Contents: {$updatedContents}");
                Log::info("VITE_BASE_URL: {$line}");
            }

            // Run npm build
            $process = Process::fromShellCommandline('npm run build', $templateRoot);
            // Increase timeout if needed
            $process->setTimeout(3000);
            $process->run();

            if (!$process->isSuccessful()) {
                $errorOutput = trim($process->getErrorOutput() ?: $process->getOutput());
                $cleanError = preg_replace('/\s+/', ' ', $errorOutput);
                Log::error("Template Build failed: " . $cleanError);
                throw new \Exception("Template Build failed: " . $cleanError);
            }
            else{
                Log::info("Template Build NPM Successful");
                Log::info("Template Build Root: {$templateRoot}");
                Log::info("Process NPM Output: {$process->getOutput()}");
            }

            // Copy the built files
            $buildDirName = $template->build_directory;
            $source = "{$templateRoot}/{$buildDirName}";
            $destination = public_path("domains/{$site->site_url}/public_html");

            if (!File::exists($source)) {
                Log::error("Build directory missing: {$source}");
                throw new \Exception("Build directory missing: {$source}");
            }
            else{
                Log::info("Build directory found for deployment: {$source}");
            }

            // Delete old destination if exists
            if (File::exists($destination)) {
                if (!File::deleteDirectory($destination)) {
                    Log::error("Could not clean up previous build files on selected domain destination folder: {$destination}");
                    throw new \Exception("Could not clean up previous build files on selected domain destination folder: {$destination}");
                }
                Log::info("Deleted old build files: {$destination}");
            }

            // Copy new build files
            if (!File::copyDirectory($source, $destination)) {
                Log::error("Template Build deployment failed in selected domain. {$site->site_url}");
                throw new \Exception("Template Build deployment failed in selected domain. {$site->site_url}");
            }

            DB::commit();

            Log::info("Deployment succeeded for ProjectSite #{$this->siteId} in domain #{$site->site_url}");
        } catch (\Throwable $e) {
            dd($e);
            DB::rollBack();
            Log::error("DeployProjectSite failed for #{$this->siteId}: " . $e->getMessage());

            // Attempt to cleanup: delete the ProjectSite to mimic original rollback behaviour
            try {
                $siteToDelete = ProjectSite::find($this->siteId);
                if ($siteToDelete) {
                    $siteToDelete->delete();
                    Log::info("Deleted ProjectSite #{$this->siteId} due to deploy failure.");
                }
            } catch (\Throwable $ex) {
                Log::error("Failed to delete ProjectSite #{$this->siteId} after deploy failure: " . $ex->getMessage());
            }

            // Re-throw if you want job to be retried by the queue system (optional).
            // If you re-throw, ensure you have the retry/failed-job handling configured.
            // throw $e;
        }
    }
}
