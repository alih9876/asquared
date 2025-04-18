<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Investor;
use Botble\RealEstate\Imports\InvestorImport;
use Botble\RealEstate\Models\DubaiLocations;
use Google_Client;
use Google_Service_Docs;
use Botble\RealEstate\Models\Categories;
use Botble\RealEstate\Models\PropertyCategories;
use Botble\RealEstate\Models\Feature;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\RealEstate\Repositories\Interfaces\InvestorInterface;
use Illuminate\Support\Facades\DB;
use Botble\RealEstate\Http\Requests\InvestorRequest;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Illuminate\Support\Facades\Log;
use File;

class ProcessInvestorImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $row;
    protected $importId;
    protected $isEdit = 0;
    protected $investorRepository;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $row, string $importId)
    {
        $this->row = $row;
        $this->importId = $importId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */


   



    public function handle()
    {
        try {
 

            // Skip if developer_name is not set
            if (!isset($this->row['developer_name']) || empty(trim($this->row['developer_name']))) {
                InvestorImport::incrementCounter($this->importId, 'rejected');
                return;
            }

            // // Skip if developer_name is not set
            // if (!isset($this->row['developer_name'])) {
            //     return;
            // }
            $this->investorRepository = app(InvestorInterface::class);
            
            $checkInvestor = Investor::where('name',  $this->row['developer_name'])->first();
            if ($checkInvestor == null) {
                $addInvestor = app(InvestorInterface::class)->getModel();
                $addInvestor->name =  $this->row['developer_name'];
                $addInvestor->status = 'published';
                $addInvestor->created_at = Carbon::now();

                $request = new InvestorRequest();
                app(InvestorInterface::class)->createOrUpdate($addInvestor);
                event(new CreatedContentEvent(INVESTOR_MODULE_SCREEN_NAME, $request, $addInvestor));

                $investorID = $addInvestor->id;
                InvestorImport::incrementCounter($this->importId, 'inserted');   
            }
            else{
                // Optionally update existing investor
                $checkInvestor->updated_at = Carbon::now();
                $request = new InvestorRequest();
                app(InvestorInterface::class)->createOrUpdate($checkInvestor);
                event(new UpdatedContentEvent(INVESTOR_MODULE_SCREEN_NAME, $request, $checkInvestor));

                InvestorImport::incrementCounter($this->importId, 'updated');
                $investorID = $checkInvestor->id;
            }
        


        
        } catch (\Exception $e) {
            
            Log::error('Failed to process property import: ' . $e->getMessage());
            InvestorImport::incrementCounter($this->importId, 'rejected');
            throw $e;
        }
    }
}
