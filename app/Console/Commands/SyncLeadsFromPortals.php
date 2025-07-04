<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\LeadSyncService;
use Illuminate\Support\Facades\Log;


class SyncLeadsFromPortals extends Command
{
    protected $signature = 'leads:sync';
    protected $description = 'Sync leads from Bayut and Dubizzle to Bitrix CRM';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->error('Starting lead sync...');
        Log::info("Starting lead sync...");
        $service = new LeadSyncService();

        $service->syncFromPortal([
            'portal' => 'bayut',
            'api_url' => env('BAYUT_API_URL','https://www.bayut.com/api-v7/stats/website-client-leads'),
            'api_key' => env('BAYUT_API_KEY','006573203f89d7357afdbc5804da9505'),
        ]);

        $service->syncFromPortal([
            'portal' => 'dubizzle',
            'api_url' => env('DUBIZZLE_API_URL','https://dubizzle.com/profolio/api-v7/stats/website-client-leads'),
            'api_key' => env('DUBIZZLE_API_KEY','006573203f89d7357afdbc5804da9505'),
        ]);

        $this->error('Lead sync complete.');
            Log::info("Lead sync complete.");

    }
}
