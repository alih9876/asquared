<?php

namespace App\Services;

use Botble\RealEstate\Models\Consult;
use App\SyncLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Botble\RealEstate\Models\Category;

class LeadSyncService
{
    public function syncFromPortal(array $config)
    {
     
            Log::info("Started Sync Service For Portal: ".$config['portal']);
        $timestamp = $this->getLastTimestamp($config['portal']);
           Log::info($config['portal']. "Portal Last Synced At: ".$timestamp);
        // $timestamp = '2024-12-01 00:00:00'; // pick a date you know had leads
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $config['api_key'],
        ])->get($config['api_url'], [
            'type' => 'leads',
            'timestamp' => $timestamp,
        ]);
     
        if (!$response->successful()) {
            Log::error("Failed to fetch leads from {$config['portal']}: " . $response->body());
            return;
        }
     
        $data = $response->json();
        $leads = is_array($data) ? $data : [];
  
        if (!is_array($leads)) {
            Log::warning("Unexpected lead structure from {$config['portal']}: " . json_encode($data));
            return;
        }
      
        Log::error($leads);
        foreach ($leads as $lead) {
               // 1) look for an existing lead by portal + external lead_id
            $existing = Consult::where('source', $config['portal'])
            ->where('lead_number', $lead['lead_id'])
            ->first();
             if ($existing) {
            // 2) update the existing record and skip Bitrix
                $existing->update([
                    'name'              => $lead['client_name'] ?? $existing->name,
                    'email'             => $lead['client_email'] ?? $existing->email,
                    'phone'             => $lead['client_phone'] ?? $existing->phone,
                    'project_id'        => $lead['project_id'] ?? $existing->project_id,
                    'property_id'       => $lead['property_id'] ?? $existing->property_id,
                    'property_ref_no'   => $lead['property_reference'] ?? $existing->property_ref_no,
                    'property_type_id'  => $this->resolvePropertyType($lead['current_type']),
                    'content'           => $lead['message'] ?? $existing->content,
                    'lead_date'         => $lead['date_time'] ?? $existing->lead_date,
                    'updated_at'      => Carbon::now(),
                ]);

            Log::info("Updated existing lead {$lead['lead_id']} from {$config['portal']}");
            } 
            else {
                $local = $this->storeLocally($lead, $config['portal']);
                Log::info("Inserted Lead For Portal: ".$config['portal']." (ID {$local->id})");

                $mapped = $this->mapLead($lead, $config['portal']);
                $mapped['COMMENTS'] .= "\n\nInternal Lead ID: " . $local->id;

                $this->pushToBitrix($mapped);
            }
        }

        if (count($leads)) {
            $this->saveTimestamp($config['portal'], now()->format('Y-m-d H:i:s'));
        }
    }

    protected function mapLead(array $lead, string $source)
    {
        if($lead['property_reference'] && $lead['property_reference'] != ""){
            $propertyReference = $lead['property_reference'];
        }
        else{
            $propertyReference ='No Ref';
        }

        if($lead['current_type'] && $lead['current_type'] != ""){
            $comments = ($lead['message'] ?? '') . "
            Current Type: " . $lead['current_type']. "
            Date Time: " . $lead['date_time'];
        }
        else{
            $comments = ($lead['message'] ?? '') . "
            Current Type: " . $lead['current_type']. "
            Date Time: " . $lead['date_time'];
        }
        
        return [
            // 'TITLE' => 'Lead from Portal - ' . ($propertyReference),
            'TITLE' => 'New Lead from ' . ucfirst($source) . ' - ' .  ($propertyReference),
            'SOURCE_ID' => strtoupper($source),
            'NAME' => $lead['client_name'] ?? 'Unknown',
            'PHONE' => [
                ['VALUE' => $lead['client_phone'] ?? '', 'VALUE_TYPE' => 'MOBILE']
            ],
            'EMAIL' => [
                ['VALUE' => $lead['client_email'] ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            'COMMENTS' => $comments,
            'ASSIGNED_BY_ID' => 1,
          
        ];
    }

    protected function pushToBitrix(array $fields)
    {
        $response = Http::post(env('BITRIX_WEBHOOK_URL'), [
            'fields' => $fields,
        ]);
        if (!$response->successful()) {
            Log::error('Failed to push lead to Bitrix: ' . $response->body());
        }
        else{
            Log::info("Pushed Lead");
        }
    }

    protected function storeLocally(array $lead, string $source)
    {
   
        if($lead['current_type'] && $lead['current_type'] != ""){
            $checkType = Category::where('name',$lead['current_type'])->first();
            if($checkType){
                $propertyTypeID = $checkType->id;
            }
            else{
           
                $addCat = new Category;
                $addCat->name = $lead['current_type'];
                $addCat->status = 'published';
                $addCat->p_type = json_encode(["rent", "buy", "commercial-rent", "commercial-buy"]);
                $addCat->save();
             
                $propertyTypeID = $addCat->id;
            }
        }
        else{
            $propertyTypeID = null;
        }
    
        return Consult::create([
            'name'        => $lead['client_name'] ?? 'Unknown',
            'email'       => $lead['client_email'] ?? null,
            'phone'       => $lead['client_phone'] ?? null,
            'project_id'  => null,
            'property_id' => $lead['property_id'] ?? null,
            'property_ref_no' => $lead['property_reference'] ?? null,
            'property_type_id' => $propertyTypeID,
            'content'     => $lead['message'] ?? null,
            // 'status'      => 'new',
            'source'      => $source,
            'lead_number' => $lead['lead_id'] ?? null,
            'lead_date' => $lead['date_time'] ?? null,
            'created_at'      => Carbon::now(),
        ]);
    }

    protected function getLastTimestamp(string $portal): string
    {
        $log = SyncLog::find($portal);

        if ($log) {
            return $log->last_synced_at;
        }

        // If no log exists, find the most recent local lead from this portal
        $latestLead = Consult::where('source', $portal)
            ->orderByDesc('created_at')
            ->first();

        return $latestLead
            ? $latestLead->created_at->format('Y-m-d H:i:s')
            : now()->subDays(180)->format('Y-m-d H:i:s'); // default: 6 months back
    }

    protected function saveTimestamp(string $portal, string $timestamp)
    {
        SyncLog::updateOrCreate(
            ['portal' => $portal],
            ['last_synced_at' => $timestamp]
        );
    }
}
