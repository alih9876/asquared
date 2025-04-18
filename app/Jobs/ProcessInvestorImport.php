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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\Base\Events\CreatedContentEvent;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Illuminate\Support\Facades\Log;
use File;

class ProcessInvestorImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $row;
    protected $importId;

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
     
            $checkInvestor = Investor::where('name',  $this->row['developer_name'])->first();
            if ($checkInvestor == null) {
                $addInvestor = new Investor;
                $addInvestor->name =  $this->row['developer_name'];
                $addInvestor->status = 'published';
                $addInvestor->created_at = Carbon::now();
                $addInvestor->save();
                $investorID = $addInvestor->id;
                InvestorImport::incrementCounter($this->importId, 'inserted');
            }
            else{
                // Optionally update existing investor
                $checkInvestor->updated_at = Carbon::now();
                $checkInvestor->save();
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
