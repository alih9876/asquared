<?php

namespace App\Services;

use Botble\RealEstate\Models\Consult;
use App\SyncLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Botble\RealEstate\Models\Category;

class LeadPushService
{
    public function PushFromPortal(array $config)
    {
     
       Log::info("Started Push Service For Portal: ".$config['portal']);
     
        $data = $config;
        $leads = is_array($data) ? $data : [];
     
        Log::error($leads);
             
               // 1) look for an existing lead by portal + external lead_id
            $existing = Consult::where('source', $leads['portal'])
            ->where('lead_number', $leads['id'])
            ->first();
             if ($existing) {
            // 2) update the existing record and skip Bitrix
                $existing->update([
                    'name'              => $leads['agent']['name'] ?? $existing->name,
                    'email'             => $leads['agent']['email'] ?? $existing->email,
                    'phone'             => $leads['agent']['phone'] ?? $existing->phone,
                    'project_id'        => $existing->project_id,  //static
                    'property_id'       => $existing->property_id, //static
                    'property_ref_no'   => $existing->property_ref_no, //static
                    'property_type_id'  => $existing->property_type_id, //static
                    'content'           =>$existing->content, //static
                    'lead_date'         => $existing->lead_date, //static
                    'updated_at'      => Carbon::now(),
                ]);


        

            Log::info("Updated existing lead {$leads['id']} from {$leads['portal']}");
            } 
            else {
                $local = $this->storeLocally($leads, $leads['portal']);
                Log::info("Inserted Lead For Portal: ".$leads['portal']." (ID {$local->id})");
                $mapped = $this->mapLead($leads, $leads['portal']);
                $mapped['COMMENTS'] .= "\n\nInternal Lead ID: " . $local->id;
                $this->pushToBitrix($mapped);
            }

    }

    protected function mapLead(array $lead, string $source)
    {
        if(isset($lead['property_reference'])){
             $propertyReference = $lead['property_reference'];
        }
        else{
            $propertyReference = '105280-zrMrmG';
        }

        if(isset($lead['date_time'])){
             $dateTime = $lead['date_time'];
        }
        else{
            $dateTime = Carbon::now();
        }

         if(isset($lead['current_type'])){
            $currentType = $lead['current_type'];
         }
         else{
            $currentType = 'Duplex';
         }

        if(isset($lead['message'])){
             $message = $lead['message'];
        }
        else{
            $message = 'This is test push lead from '.$source;
        }


         $comments = ($message ?? '') . "
            Current Type: ".$currentType."
            Date Time: " . $dateTime;
        
        return [
            // 'TITLE' => 'Lead from Portal - ' . ($propertyReference),
            'TITLE' => 'New Push Lead from ' . ucfirst($source) . ' - ' .  ($propertyReference),
            'SOURCE_ID' => strtoupper($source),
            'NAME' => $lead['agent']['name'] ?? 'Unknown',
            'PHONE' => [
                ['VALUE' => $lead['agent']['phone'] ?? '', 'VALUE_TYPE' => 'MOBILE']
            ],
            'EMAIL' => [
                ['VALUE' => $lead['agent']['email'] ?? '', 'VALUE_TYPE' => 'WORK']
            ],
            'COMMENTS' => $comments,
            'ASSIGNED_BY_ID' => 1,
            
        ];
    }



    //  protected function mapLead(array $lead, string $source)
    // {
    //     if($lead['property_reference'] && $lead['property_reference'] != ""){
    //         $propertyReference = $lead['property_reference'];
    //     }
    //     else{
    //         $propertyReference ='No Ref';
    //     }

    //     if($lead['current_type'] && $lead['current_type'] != ""){
    //         $comments = ($lead['message'] ?? '') . "
    //         Current Type: " . $lead['current_type']. "
    //         Date Time: " . $lead['date_time'];
    //     }
    //     else{
    //         $comments = ($lead['message'] ?? '') . "
    //         Current Type: " . $lead['current_type']. "
    //         Date Time: " . $lead['date_time'];
    //     }
        
    //     return [
    //         // 'TITLE' => 'Lead from Portal - ' . ($propertyReference),
    //         'TITLE' => 'Lead from ' . ucfirst($source) . ' - ' .  ($propertyReference),
    //         'NAME' => $lead['client_name'] ?? 'Unknown',
    //         'PHONE' => [
    //             ['VALUE' => $lead['client_phone'] ?? '', 'VALUE_TYPE' => 'MOBILE']
    //         ],
    //         'EMAIL' => [
    //             ['VALUE' => $lead['client_email'] ?? '', 'VALUE_TYPE' => 'WORK']
    //         ],
    //         'COMMENTS' => $comments,
    //         'ASSIGNED_BY_ID' => 1,
    //         'SOURCE_ID' => strtoupper($source),
    //     ];
    // }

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
   
      
        if(isset($lead['current_type'])){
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
                $propertyTypeID = 1;
            }
        }
        else{
            $propertyTypeID = 1;
        }
      
        if(isset($lead['property_reference'])){
             $prop_ref_no = $lead['property_reference'];
        }
        else{
            $prop_ref_no = '105280-zrMrmG';
        }


        if(isset($lead['message'])){
             $message = $lead['message'];
        }
        else{
            $message = 'This is test push lead from '.$source;
        }


        if(isset($lead['date_time'])){
             $dateTime = $lead['date_time'];
        }
        else{
            $dateTime = Carbon::now();
        }



        if(isset($lead['property_id'])){
             $propertyID = $lead['property_id'];
        }
        else{
            $propertyID = 10424267;
        }





    
        return Consult::create([
            'name'        => isset($lead['agent']['name']) ? $lead['agent']['name']: 'Unknown',
            'email'       => isset($lead['agent']['email']) ? $lead['agent']['email']: null,
            'phone'       => isset($lead['agent']['phone'])  ? $lead['agent']['phone']: null,
            'project_id'  => null,
            'property_id' => $propertyID,  //static
            'property_ref_no' => $prop_ref_no, //static
            'property_type_id' => $propertyTypeID,  //static
            'content'     => $message, //static
            // 'status'      => 'new',
            'source'      => $source,
            'lead_date' => $dateTime,  //static
            'lead_number' => isset($lead['id']) ?  $lead['id'] : null,
            'created_at'      => Carbon::now(),
        ]);


        //  return Consult::create([
        //     'name'        => $lead['client_name'] ?? 'Unknown',
        //     'email'       => $lead['client_email'] ?? null,
        //     'phone'       => $lead['client_phone'] ?? null,
        //     'project_id'  => null,
        //     'property_id' => $lead['property_id'] ?? null,
        //     'property_ref_no' => $lead['property_reference'] ?? null,
        //     'property_type_id' => $propertyTypeID,
        //     'content'     => $lead['message'] ?? null, //static
        //     // 'status'      => 'new',
        //     'source'      => $source,
        //     'lead_date' => Carbon::now() ?? null,  //static

        //     'lead_number' => $lead['id'] ?? null,
        //     'created_at'      => Carbon::now(),
        // ]);

    }

 
}
