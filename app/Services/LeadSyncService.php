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
     
        $timestamp = $this->getLastTimestamp($config['portal']);
   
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
      
        foreach ($leads as $lead) {
            $localLead = $this->storeLocally($lead, $config['portal']);
        
            $mapped = $this->mapLead($lead,$config['portal']);
            $mapped['COMMENTS'] .= "\n\nInternal Lead ID: " . $localLead->id;
        
            $this->pushToBitrix($mapped);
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
            'TITLE' => 'Lead from ' . ucfirst($source) . ' - ' .  ($propertyReference),
            'NAME' => $lead['client_name'] ?? 'Unknown',
            'PHONE' => [
                ['VALUE' => $lead['client_phone'] ?? '', 'VALUE_TYPE' => 'MOBILE']
            ],
            'EMAIL' => [
                ['VALUE' => $lead['client_email'] ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            'COMMENTS' => $comments,
            // 'SOURCE_ID' => 'WEB',
            'SOURCE_ID' => strtoupper($source),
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
