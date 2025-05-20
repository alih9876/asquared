<?php

namespace App\Console\Commands;

use Google_Client;
use Google_Service_Drive;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PropertyDataImport;
use App\Jobs\ProcessPropertiesImport;
use App\Jobs\ProcessInvestorImport;
use Google\Service\Drive\DriveFile;
use Google_Service_Sheets;
use Illuminate\Support\Str;
use DOMDocument;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Investor;
class ProcessGoogleDriveFiles extends Command
{
    protected $signature = 'google:rimport';
    protected $gClient;
    protected $description = 'Download Excel files from Google Drive and process them';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        set_time_limit(0);

        $this->info('Starting to fetch folders and Excel files from Google Drive...');

        $credentialsPath = public_path('storage/ccd.json');
        $tokenPath = Storage::path('token.json');

        $client = $this->getGoogleApiClient($credentialsPath, $tokenPath);
        $this->gClient = $client;
        if (!$client) {
            return;
        }

        $driveService = new Google_Service_Drive($client);
        $sheetsService = new Google_Service_Sheets($client);

        $query = "name='Content Developer Data' and mimeType='application/vnd.google-apps.spreadsheet' and sharedWithMe";
        $results = $driveService->files->listFiles([
            'q' => $query,
            'spaces' => 'drive',
            'fields' => 'files(id)',
        ]);

        if (empty($results->getFiles())) {
            $this->error('Google Sheet "Content Developer Data" not found in Shared with me.');
            return null;
        }else{
            // $this->info("file to hy");
        }

        $spreadsheetId = $results->getFiles()[0]->getId();

        $range = 'Projects by Developer';

        $this->info("Reading project listings from 'Projects by Developer' sheet...");

        try {
            $response = $sheetsService->spreadsheets_values->get($spreadsheetId, $range);
            $values = $response->getValues();

            if (empty($values)) {
                $this->error('No data found in the specified sheet.');
                return;
            }

            // Skip the header row if it exists
            $dataRows = array_slice($values, 1);
            $index = 0;
            foreach ($dataRows as $row) {
                if($index > 10){
                    break;
                }
                $index++;
                if (isset($row[0]) && isset($row[1])) { // Column A (Developer Name), Column B (Project Title)
                    $developerNameFromSheet = trim($row[0]);
                    $projectTitleWithDeveloper = trim($row[1]);
                    $descriptionLink = null;
                    if (isset($row[6])) { // Assuming Column G is index 6 (0-based)
                        $descriptionLink = trim($row[6]);

                    }else{
                        continue;
                    }

                    // Remove "by [developer name]" from the project title
                    $projectNameForSearch = $this->extractProjectName($projectTitleWithDeveloper, $developerNameFromSheet);

                    $this->info("Processing project: " . $projectTitleWithDeveloper . " (Searching for: " . $projectNameForSearch . ")");

                    $extractedDataFolderId = '1ptnjmgpCyHDKXPzjkhBzNMFfZVp04IJF';

                    // Search for a matching folder in ExtractedData
                    $folderQuery = "'" . $extractedDataFolderId . "' in parents and mimeType = 'application/vnd.google-apps.folder' and name contains '" . $this->sanitizeFolderName($projectNameForSearch) . "' and trashed = false";
                    $folderResults = $driveService->files->listFiles([
                        'q' => $folderQuery,
                        'corpora' => 'allDrives',
                        'includeItemsFromAllDrives' => true,
                        'supportsAllDrives' => true,
                        'fields' => 'files(id, name)',
                    ]);

                    foreach ($folderResults->getFiles() as $extractedDataFolder) {
                        $extractedDataFolderName = $extractedDataFolder->getName();
                        $extractedDataFolderId = $extractedDataFolder->getId();

                        $this->info("Found matching folder: " . $extractedDataFolderName . " (ID: " . $extractedDataFolderId . ")");

                        $excelFileName = $extractedDataFolderName . '_details' . '.xlsx';
                        $imageFolderNameInDrive = 'images';

                        $this->info("Searching for Excel file '$excelFileName' inside folder '$extractedDataFolderName' (ID: $extractedDataFolderId)...");
                        $excelFileResults = $driveService->files->listFiles([
                            'q' => "'" . $extractedDataFolderId . "' in parents and name = '$excelFileName' and mimeType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' and trashed = false",
                            'corpora' => 'allDrives',
                            'includeItemsFromAllDrives' => true,
                            'supportsAllDrives' => true,
                            'fields' => 'files(id, name, webContentLink)',
                        ]);
                        $found = 0;
                        foreach ($excelFileResults->getFiles() as $excelFile) {
                            $found = 1;
                            $this->info("Found Excel File: " . $excelFile->getName() . " (ID: " . $excelFile->getId() . ")");

                            //projectNameForSearch
                            $property = Property::where('name', $projectNameForSearch)->first();
                            // $this->error('Property Name Trimmed:- '.$projectNameForSearch);

                            try {
                                $description = $this->fetchWordFileContentV1($driveService, $descriptionLink);

                                if ($description) {
                                    $this->info("found for description ");
                                    $finalPropertyData['description'] = $description;
                                }else{
                                    $this->error("not found description ");
                                }


                            } catch (\Exception $e) {
                                $this->error('Failed for description ' . $e->getMessage());
                                throw $e;
                            }

                        if($property){
                                // Just Update Description. No need to do any other update.
                                $property->content = $description;
                                    $property->save();
                               

                        }else{
                                // Download and process drive data.
                            $this->error('No Record Found in current db ');
                            try {
                                $localFilePath = $this->downloadExcelFile($driveService, $excelFile);
                                $this->importExcelData($localFilePath, $extractedDataFolderName, $driveService, $extractedDataFolderId, $imageFolderNameInDrive, $excelFile, $description);
                                Storage::delete($localFilePath);
                            } catch (\Maatwebsite\Excel\Exceptions\LaravelExcelException $e) {
                                $this->error("Error importing Excel file " . $excelFile->getName() . ": " . $e->getMessage());
                            } catch (\Exception $e) {
                                $this->error("An unexpected error occurred while importing " . $excelFile->getName() . ": " . $e->getMessage());
                            }
                        }


                    }
                    if($found == 0)
                    {
                        $this->error('No found = '.$excelFileName);
                    }
                }
            }
        }

        $this->info("Finished processing projects.");

    } catch (\Google\Service\Exception $e) {
        $this->error('Error reading Google Sheet: ' . $e->getMessage());
    }
}

private function getGoogleApiClient(string $credentialsPath, string $tokenPath): ?Google_Client
{
    $client = new Google_Client();
    $client->setApplicationName('Asquared');
    $client->setAuthConfig($credentialsPath);
    $client->setAccessType('offline');
    $client->addScope(Google_Service_Drive::DRIVE_READONLY);

    if (file_exists($tokenPath)) {
        $accessToken = json_decode(file_get_contents($tokenPath), true);
        $client->setAccessToken($accessToken);
    }

    if ($client->isAccessTokenExpired()) {
        if ($client->getRefreshToken()) {
            $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
        } else {
            $authUrl = $client->createAuthUrl();
            $this->info('Open the following URL in your browser and authorize the application:');
            $this->line($authUrl);
            $this->output->newLine();
            $authCode = $this->ask('Enter the authorization code:');
            $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);
            $client->setAccessToken($accessToken);

            if (isset($accessToken['error'])) {
                $this->error('Error fetching access token: ' . $accessToken['error']);
                return null;
            }

            if (!file_exists(dirname($tokenPath))) {
                mkdir(dirname($tokenPath), 0700, true);
            }
            file_put_contents($tokenPath, json_encode($client->getAccessToken()));
            $this->info('Token stored successfully in ' . $tokenPath);
        }
    }

    return $client;
}

protected function sanitizeFolderName(string $folderName): string
{
        return str_replace([' ', '-', '_'], '_', $folderName); // Keep case for better matching
    }

    protected function extractProjectName(string $projectTitle): string
    {
        $cleanedTitle = preg_replace('/(?i)\s*by\s*.*/', '', $projectTitle);
        return trim($cleanedTitle);
    }

    



    private function importExcelData(string $localFilePath, string $subFolderName, Google_Service_Drive $driveService, string $subFolderId, string $imageFolderNameInDrive, \Google_Service_Drive_DriveFile $excelFile, $description): void
    {
        $this->info("Processing Excel file: " . $localFilePath);
        $import = new PropertyDataImport($subFolderName, $driveService, $subFolderId, $imageFolderNameInDrive, $excelFile, $this, null, null, $localFilePath);
        Excel::import($import, $localFilePath);
        $this->info("Processing Completed for file: " . $localFilePath);
        // dd($import);
        $finalPropertyData = $import->getFinalPropertyData();
        if ($finalPropertyData) {
            $imagePaths = $import->fetchImagePathsFromDrive($driveService, $subFolderId, $subFolderName);
            $finalPropertyData['images'] = json_encode($imagePaths);
            $finalPropertyData['folder'] = $subFolderName;
                    $finalPropertyData['description'] = $description;

            // $this->info("Data about to be dispatched:");
        // dump($finalPropertyData);

        // if (!empty($finalPropertyData['property_title']) && !empty($finalPropertyData['developer_name'])) {
            $this->info("Dispatching Job for: " . $finalPropertyData['property_title']);
            ProcessPropertiesImport::dispatch($finalPropertyData,  $subFolderName,$subFolderId);
            $this->info("Dispatched for file: ". $finalPropertyData['property_title']);
        } else {
            $this->error('No basic property data found.');
        }
    }

    protected function fetchPropertyDescription(
        Google_Service_Drive $driveService,
        Google_Client $client,
        ?string $developerName,
        ?string $propertyTitle
    ): ?string {
        if (!$developerName || !$propertyTitle) {
            $this->error("data e koi nai");
            return null;
        }

        try {
        // 1. Find the "Content Developer Data" Google Sheet in "Shared with me"
            $query = "name='Content Developer Data' and mimeType='application/vnd.google-apps.spreadsheet' and sharedWithMe";
            $results = $driveService->files->listFiles([
                'q' => $query,
                'spaces' => 'drive',
                'fields' => 'files(id)',
            ]);

            if (empty($results->getFiles())) {
                $this->error('Google Sheet "Content Developer Data" not found in Shared with me.');
                return null;
            }else{
            // $this->info("file to hy");
            }

            $spreadsheetId = $results->getFiles()[0]->getId();

        // 2. Initialize Google Sheets service (v1)
            $sheetsService = new Google_Service_Sheets($client);

        // 3. Read the "projects by developer" sheet
            $range = 'Projects by Developer';
            $response = $sheetsService->spreadsheets_values->get($spreadsheetId, $range, ['majorDimension' => 'ROWS']);
            $values = $response->getValues();

            if (empty($values)) {
                $this->error('Sheet "projects by developer" is empty.');
                return null;
            }
        // $this->info("sheet b hy");

            $currentDeveloper = null;
            $descriptionLink = null;

        // 4. Iterate through rows to find matching developer and project
            foreach ($values as $row) {
            // Column A: Developer Name
                if (isset($row[0]) && !empty($row[0])) {
                    $currentDeveloper = trim($row[0]);
                }

            // Check if the current row belongs to the developer we are looking for
                if ($currentDeveloper === $developerName) {
                // $this->info("Developer b hy");
                // Column B: Project Name
                    if (isset($row[1])) {
                        $projectNameInSheet = trim($row[1]);
                        $titleToMatch = strtolower(str_replace([' by ' . strtolower($developerName)], '', strtolower($propertyTitle)));
                        $projectNameInSheetLower = strtolower($projectNameInSheet);

                    // $this->info("ye check kro".$projectNameInSheetLower);

                        if (Str::contains($titleToMatch, $projectNameInSheetLower) || Str::contains($projectNameInSheetLower, $titleToMatch)) {

                        if (isset($row[6])) { // Assuming Column G is index 6 (0-based)
                            $descriptionLink = trim($row[6]);
                            // $this->info("link mil gya".$descriptionLink);
                            break;
                        }
                    }
                }
            }
            if ($currentDeveloper !== $developerName && $descriptionLink !== null) {
                break;
            }
        }

        if ($descriptionLink) {
            // 5. Fetch content from the linked Google Doc (v1 might have different methods)
            return $this->fetchWordFileContentV1($driveService, $descriptionLink);
        }

        return null;

    } catch (\Google_Service_Exception $e) {
        // Log::error('Error fetching property description from Google Drive: ' . $e->getMessage());
        $this->error("masla". $e->getMessage());
        return null;
    }catch (Exception $e) {
        // Log::error('Error fetching property description from Google Drive: ' . $e->getMessage());
        $this->error("masla g". $e->getMessage());
        return null;
    }
}

protected function fetchWordFileContentV1(Google_Service_Drive $driveService, string $fileUrl): ?string
{



    try {
            // Initialize cURL
        $ch = curl_init($fileUrl);

// Set cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);  // Disable SSL verification if needed (not recommended for production)
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);   // Follow redirects

// Execute cURL request
$content = curl_exec($ch);

// Check for errors
if(curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
}

// Close the cURL handle
curl_close($ch);

// echo $content;  // Output the content or process it

// dump($content)

libxml_use_internal_errors(true); // Prevent warnings on invalid HTML

$dom = new DOMDocument();
$dom->loadHTML($content);

// Remove all <script> tags
$scripts = $dom->getElementsByTagName('script');
$remove = [];
foreach ($scripts as $script) {
    $remove[] = $script;
}
foreach ($remove as $item) {
    $item->parentNode->removeChild($item);
}

$cleanHtml = $dom->saveHTML();
return $cleanHtml;

} catch (\Exception $e) {
    $this->error('An unexpected error occurred while fetching Word file content: ' . $e->getMessage());
    return null;
}
}

protected function fetchWordFileContent($driveService,  $fileUrl): ?string
{
    try {
        // Extract the file ID from the URL (assuming a standard Drive file URL)
        if (preg_match('/\/d\/([a-zA-Z0-9_-]+)\/edit/', $fileUrl, $matches)) {
            $fileId = $matches[1];
        } elseif (preg_match('/id=([a-zA-Z0-9_-]+)/', $fileUrl, $matches)) {
            $fileId = $matches[1];
        } else {
            $this->error('Could not extract Drive file ID from URL: ' . $fileUrl);
            return null;
        }

        // Export the Google Doc as HTML
        $response = $driveService->files->export($fileId, 'text/html');
        return $response->getBody()->getContents();

    } catch (\Google\Service\Exception $e) {
        Log::error('Error fetching content from Google Doc: ' . $e->getMessage());
        return null;
    }
}

public function fetchImagePathsFromDrive($driveService, $propertyFolderId, $folderName, $imageSubfolderName): array
{
    $imagePaths = [];
    $results = $driveService->files->listFiles([
        'q' => "'" . $propertyFolderId . "' in parents and name = '" . $imageSubfolderName . "' and mimeType = 'application/vnd.google-apps.folder'",
        'corpora' => 'allDrives',
        'includeItemsFromAllDrives' => true,
        'supportsAllDrives' => true,
        'fields' => 'files(id)',
    ]);

    $imageSubfolderId = $results->getFiles()[0]->getId() ?? null;

    if ($imageSubfolderId) {
        $imageFileResults = $driveService->files->listFiles([
            'q' => "'" . $imageSubfolderId . "' in parents and mimeType contains 'image/'",
            'corpora' => 'allDrives',
            'includeItemsFromAllDrives' => true,
            'supportsAllDrives' => true,
            'fields' => 'files(name)',
        ]);

        foreach ($imageFileResults->getFiles() as $imageFile) {
            $imagePaths[] = 'properties/' . $folderName . '/images/' . $imageFile->getName();
        }
    }

    return $imagePaths;
}

public function debug($message, array $context = []): void
{
    Log::debug($message, $context);
}

private function downloadExcelFile(Google_Service_Drive $driveService, \Google_Service_Drive_DriveFile $excelFile): string
{
        // $this->info("Downloading Excel file: " . $excelFile->getName());
    $response = $driveService->files->get($excelFile->getId(), ['alt' => 'media']);
    $excelContent = $response->getBody()->getContents();
    $localFilePath = Storage::path('temp_drive_excel/' . $excelFile->getName());
    Storage::put('temp_drive_excel/' . $excelFile->getName(), $excelContent);
    return $localFilePath;
}
}