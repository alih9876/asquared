<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsUnknownSheets;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\File;
use App\Jobs\ProcessPropertyImport;
use App\Imports\SharedProjectData;

class ProjectDataImportDubizzle implements ToCollection, WithHeadingRow, WithMultipleSheets, WithChunkReading, SkipsEmptyRows, SkipsUnknownSheets
{
    protected $subFolderName;
    protected $service;
    protected $subFolderId;
    protected $imageFolderNameInDrive;
    protected $excelFile;
    protected $command;
    // protected $currentSheetTitle;
    protected SharedProjectData $finalProjectData;
    protected $excelFilePath;
    // protected $finalProjectData = [];

    protected $projectData = []; // To store data across sheets

    protected $expectedBasicDetailsKeys = [
        'developer',
        'areaname',
        'location',
        'projectname',
        'propertytype',
        'startingprice',
        'bedrooms',
        'handover',
        'payment plan',
        'latlng',
        // Add other keys from Basic Details as needed
    ];

    protected $expectedKeys = [
        'developer_name',
        'location',
        'project_title',
        'project_type',
        'banner_image',
        'price_from',
        'area_from',
        'bedroom_option',
        'dld_waiver',
        'date_finish',
        'amenities',
        'images',
        'folder',
        'total_installments',
        'installment_details',
        // 'milestone',
        // 'milestone_due_on',
        // 'milestone_payment',
        'floor_plan',
        'brochure',
        'payment_plan',
        'video',
        'longitude',
        'xml_feed',
        'generic_feed',
        'living_type',
        // 'unit_number',
        // 'purpose',
        'status',
        'completion_status',
        // 'square',
        'faq',
    ];


    public function __construct($subFolderName, $service, $subFolderId, $imageFolderNameInDrive, $excelFile, $command, $currentSheetTitle = null,SharedProjectData $sharedData = null, $localFilePath = null)
    {
        $this->subFolderName = $subFolderName;
        $this->service = $service;
        $this->subFolderId = $subFolderId;
        $this->imageFolderNameInDrive = $imageFolderNameInDrive;
        $this->excelFile = $excelFile;
        $this->command = $command;
        $this->finalProjectData = $sharedData ?? new SharedProjectData();
        $this->currentSheetTitle = $currentSheetTitle;
        $this->localFilePath = $localFilePath;
    }

    public function setCurrentSheetTitle(string $title)
    {
        $this->currentSheetTitle = $title;
        return $this;
    }

    public function getFinalProjectData(): ?array { 
        // $this->command->info("Here is final project data"); 
        return $this->finalProjectData->finalProjectData; 
    }

    




    public function sheets(): array
    {
        // dd($this->excelFile);
        $spreadsheet = IOFactory::load($this->localFilePath);
    $sheetNames = $spreadsheet->getSheetNames();

    $sheets = [];

    $sheetMap = [
        'Basic Details',
        'Important Dates',
        'Amenities',
        'Payment Plans',
        'Unit Plans',
        'Important Links',
        'Floor Plan Details',
        'FAQ',
    ];

    foreach ($sheetMap as $sheetName) {
        if (in_array($sheetName, $sheetNames)) {
            $sheets[$sheetName] = new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                $sheetName,
                $this->finalProjectData,
                $this->localFilePath
            );
        }
    }

    return $sheets;

     
    }

    public function onUnknownSheet($sheetName)
    {
        $this->command->warn("Sheet '$sheetName' was skipped.");
    }

    public function collection(Collection $rows)
    {
        $sheetTitle = $this->currentSheetTitle;
        // $this->command->info('collection() method called for sheet: ' . $sheetTitle . ' in file: ' . $this->excelFile->getName() . ' (Chunk)');
        // \Illuminate\Support\Facades\Log::debug('Chunk Data (' . $sheetTitle . '): ', $rows->toArray());

        switch ($sheetTitle) {
            case 'Basic Details':
            // $this->command->info(' Processing Basic Details...');

            $projectData = array_fill_keys($this->expectedKeys, null);

            $details = $rows->pluck('details', 'feature')->toArray();

            $floorPlans = [];
            $brochures = [];

        
            if(isset($details['ProjectName'])){
                $detailsProjectName = trim($details['ProjectName']);
            }
            else if(isset($details['Project Name (EN)'])){
                $detailsProjectName = trim($details['Project Name (EN)']);
            }
            else{
                $detailsProjectName = null;
            }

            if(isset($details['Developer'])){
                $detailsDeveloperName = trim($details['Developer']);
            }
            else if(isset($details['Developer Name (EN)'])){
                $detailsDeveloperName = trim($details['Developer Name (EN)']);
            }
            else{
                $detailsDeveloperName = null;
            }

            if(isset($details['Description'])){
                $detailsDescription = trim($details['Description']);
            }
            else if(isset($details['Description (EN)'])){
                $detailsDescription = trim($details['Description (EN)']);
            }
            else{
                $detailsDescription = null;
            }

            if(isset($details['AreaName'])){
                $detailsLocation = trim($details['AreaName']);
            }
            else if(isset($details['Address'])){
                $detailsLocation = trim($details['Address']);
            }
            else{
                $detailsLocation = null;
            }


            if(isset($details['PropertyType'])){
                $detailsPropertyType = trim($details['PropertyType']);
            }
            else if(isset($details['Unit Type (EN)'])){
                $detailsPropertyType = trim($details['Unit Type (EN)']);
            }
            else{
                $detailsPropertyType = null;
            }

            if(isset($details['StartingPrice'])){
                $detailsPrice = trim($details['StartingPrice']);
            }
            else if(isset($details['Starting Price'])){
                $detailsPrice = trim($details['Starting Price']);
            }
            else{
                $detailsPrice = null;
            }


            if(isset($details['ImageLink'])){
                $detailsImageLink = trim($details['ImageLink']);
            }
            else{
                $detailsImageLink = null;
            }



        
            $projectData['project_title'] = $detailsProjectName;
          
            $projectData['name'] = $projectData['project_title'];
            $projectData['community'] = $projectData['project_title'];
            $projectData['subcommunity'] = $projectData['project_title'];
            $projectData['developer_name'] = $detailsDeveloperName;
            $projectData['description'] = $detailsDescription;
            $projectData['location'] = $detailsLocation;
            $projectData['project_type'] = $detailsPropertyType;
            $projectData['price_from'] = $detailsPrice;
            $projectData['banner_image'] = $detailsImageLink;
            if (isset($details['Lat,Lng'])) {
                $coords = explode(',', trim($details['Lat,Lng']));
                if (count($coords) == 2) {
                    $projectData['longitude'] = trim($coords[1]) . ',' . trim($coords[0]);
                    
                }
            }
            else{
                 if (isset($details['Longitude']) && isset($details['Latitude'])) {
                    $projectData['longitude'] = trim($details['Longitude']) . ',' . trim($details['Latitude']);
                 }
            }
            // $floorPlanResults = $this->service->files->listFiles([
            //                 'q' => "'" . $this->subFolderId . "' in parents and name contains 'file' and (mimeType = 'application/pdf' or mimeType contains 'image/')",
            //                 'corpora' => 'allDrives',
            //                 'includeItemsFromAllDrives' => true,
            //                 'supportsAllDrives' => true,
            //     'fields' => 'files(name, id)', // Include 'id'
            // ]);

            
            // $floorPlanResults = $this->service->files->listFiles([
            //     'q' => "'" . $this->subFolderId . "' in parents and " .
            //            "(name contains 'Type ' or name contains 'Tyep ') and " . // Handle potential typo 'Tyep'
            //            "(mimeType = 'application/pdf' or mimeType contains 'image/') and " .
            //            "trashed = false",
            //     'corpora' => 'allDrives',
            //     'includeItemsFromAllDrives' => true,
            //     'supportsAllDrives' => true,
            //     'fields' => 'nextPageToken, files(name, id, mimeType)',
            // ]);


             $floorPlanResults = $this->service->files->listFiles([
                'q' => "'" . $this->subFolderId . "' in parents and " .
                      "mimeType contains 'image/' and " .
                        "not name contains 'important_link_' and " .
                       "trashed = false",
                'corpora' => 'allDrives',
                'includeItemsFromAllDrives' => true,
                'supportsAllDrives' => true,
                'fields' => 'nextPageToken, files(name, id, mimeType)',
            ]);


         
            $brochureFiles = [];
            $floorPlans = [];
             
            foreach ($floorPlanResults->getFiles() as $file) {
                $floorPlans[] = ['name' => $file->getName(), 'id' => $file->getId()];
               
            }
            $projectData['floor_plan'] = !empty($floorPlans) ? json_encode($floorPlans) : null;


            if(isset($details['Handover'])){
                $detailsCompletionDate = trim($details['Handover']);
            }
            else{
                $detailsCompletionDate = null;
            }
            $projectData['date_finish'] = $detailsCompletionDate;

            if(isset($details['Payment Plan'])){
                $detailsPaymentPlans = trim($details['Payment Plan']);
            }
            else{
                $detailsPaymentPlans = null;
            }
            $projectData['payment_plan'] = $detailsPaymentPlans;


            if(isset($details['Bedrooms'])){
                $detailsBedrooms = trim($details['Bedrooms']);
            }
            else{
                $detailsBedrooms = null;
            }
            $projectData['bedroom_option'] = $detailsBedrooms;
            $projectData['all_basic'] = json_encode($details);
            // $projectData['purpose'] = 'Sale';
            // $projectData['completion_status'] = 'off_plan';
            $projectData['completion_status'] = 'Offplan';
            // $brochureResults = $this->service->files->listFiles([
            //                 'q' => "'" . $this->subFolderId . "' in parents and name contains 'floorplan' and (mimeType = 'application/pdf' or mimeType contains 'image/')",
            //                 'corpora' => 'allDrives',
            //                 'includeItemsFromAllDrives' => true,
            //                 'supportsAllDrives' => true,
            //     'fields' => 'files(name, id)', // Include 'id'
            // ]);
        
            $brochureResults = $this->service->files->listFiles([
                'q' => "'" . $this->subFolderId . "' in parents and " .
                       "name contains 'important_link_' and " .
                       "(mimeType = 'application/pdf') and " .
                       "trashed = false",
                'corpora' => 'allDrives',
                'includeItemsFromAllDrives' => true,
                'supportsAllDrives' => true,
                'fields' => 'nextPageToken, files(name, id, mimeType, webViewLink)',
            ]);


            foreach ($brochureResults->getFiles() as $file) {
                $brochureFiles[] = ['name' => $file->getName(), 'id' => $file->getId()];
            }
            $projectData['brochure'] = !empty($brochureFiles) ? json_encode($brochureFiles) : null;

            $this->projectData = $projectData; 
        
            $this->finalProjectData->finalProjectData = $projectData;
            break;


            case 'Important Dates':
            $importantDateDetails = [];
            
            $featureColumn = null;
            $detailsColumn = null;
          
            foreach ($rows as $rowCollection) { // Iterate through the outer Collection
                if ($rowCollection instanceof \Illuminate\Support\Collection && $rowCollection->has('feature') && $rowCollection->has('details')) {
                    $featureColumn = $rowCollection->get('feature');
                    $detailsColumn = $rowCollection->get('details');
                }
            }
        
           

            

            if (!empty($this->finalProjectData)) {
                if($featureColumn && $detailsColumn){
                     $this->finalProjectData->finalProjectData['date_finish'] =  $detailsColumn;
                }
            } else {
                $this->command->error('Important Dates Sheet found before any Basic Details.');
            }
            break;



            case 'Amenities':
            // $amenitiesList = $rows->skip(1)->flatten()->filter()->implode('$');
        
            $amenityRows = $rows->skip(1);
          
            $isSingleColumn = $amenityRows->first()->count() === 1;
            if ($isSingleColumn) {
                $amenitiesList = $amenityRows->flatten()->filter()->implode('$');
            } else {
                $amenitiesList = $rows->skip(1)  // Skip header if exists
                         ->map(function ($item) {
                             return is_array($item) ? collect($item) : $item;
                         })
                         ->pluck('amenity_name')
                         ->filter()
                         ->implode('$');
              
            }


            $this->finalProjectData->finalProjectData['amenities'] = $amenitiesList;
            break;





            case 'Payment Plans':
            $paymentPlanDetails = [];
                foreach ($rows as $rowCollection) { // Iterate through the outer Collection
                
                    if ($rowCollection instanceof \Illuminate\Support\Collection) {
                        // Normalize the keys (case-insensitive, space-to-underscore)
                        $normalized = $rowCollection->mapWithKeys(function ($value, $key) {
                            $normalizedKey = is_string($key) ? strtolower(str_replace(' ', '_', $key)) : $key;
                            return [$normalizedKey => $value];
                        });
                    
                        if ($normalized->has('value_percentage') && $normalized->has('milestone_name')) {
                            $percentage = $normalized->get('value_percentage');
                            $milestone = $normalized->get('milestone_name');

                            $percentage = trim($normalized->get('value_percentage')).'%';
                            $milestone = trim($normalized->get('milestone_name'));

                            $paymentPlanDetails[] = $percentage . ':' . $milestone;
                        }
                    }
                }
                // dump($paymentPlanDetails);
                if (!empty($this->finalProjectData)) {
                    $this->finalProjectData->finalProjectData['all_payment_plans'] = implode('$', $paymentPlanDetails);
                    // $this->command->info('  - Payment Plans: ' . $this->finalProjectData->finalProjectData['all_payment_plans']);
                } else {
                    $this->command->error('Payment Plans Sheet found before any Basic Details.');
                }
                break;





                
                case 'Unit Plans':
                // $this->command->info(' Processing Floor Plan Details...');
                $floorPlanDetails = [];
                $floorUnitPlanDetails = [];
                if (count($rows) > 1) { // Assuming the first row is the header
                    foreach ($rows as $row) {
                      
                        $type = trim($row['layout_type'] ?? null);
                        $no_of_beds = trim($row['no_of_beds'] ?? 0);
                        $priceUnit = trim($row['price'] ?? 0);
                        $areaString = trim($row['size_sq_ft'] ?? null);
                        $floor_plan_url = trim($row['floor_plan_url'] ?? null);
                        $numericArea = null;
                    
                        if ($areaString) {
                            if (preg_match('/(\d[\d,.]*)/', $areaString, $matches)) {
                                $numericArea = str_replace(',', '', $matches[1]);
                            }
                        }

                      

                        if ($type || $numericArea) {
                            $floorPlanDetails[] = [
                                'type' => $type,
                                'area' => $numericArea,
                            ];
                        
                            $floorUnitPlanDetails[] = [
                                'no_of_beds' => $no_of_beds,
                                'price' => $priceUnit,
                                'floor_plan_url' => $floor_plan_url,
                                'type' => $type,
                                'area' => $numericArea,
                            ];

                            // Optionally update main project data with first valid entries
                            if (!empty($this->finalProjectData) && empty($this->finalProjectData->finalProjectData['area_from']) && $numericArea) {
                                $this->finalProjectData->finalProjectData['area_from'] = $numericArea;
                            }
                           
                            if (!empty($this->finalProjectData && $type)) {
                                $bedroomOptions = [];
                                if (preg_match_all('/(\d+)\s*(?:BR|Bedroom|BHK)/i', $type, $matches)) {
                                    $bedroomOptions = array_map('intval', $matches[1]);
                                } elseif (preg_match('/(\d+)\s*(?:bedroom|BR|BHK)/i', $type, $matches)) {
                                    $bedroomOptions = [intval($matches[1][0])];
                                }
                                if (!empty($bedroomOptions)) {
                                    $this->finalProjectData->finalProjectData['all_bedroom_option'] = implode(',', array_unique($bedroomOptions));
                                }
                            }
                        }
                    }
                }
            
                if (!empty($this->finalProjectData)) {
                    $this->finalProjectData->finalProjectData['floor_plan_details'] = json_encode($floorPlanDetails);
                     $this->finalProjectData->finalProjectData['floor_plan_unit_details'] = json_encode($floorUnitPlanDetails);
                    // $this->command->info('  - Floor Plan Details Data: ' . json_encode($floorPlanDetails));
                } else {
                    $this->command->warning('Unit Plans found before any Basic Details.');
                }
                break;




// ... (rest of your collection() method for other sheets - these should remain largely the same as they process rows with headers) ...
            case 'FAQ':
            $faqDetails = [];
            foreach ($rows as $row) {
                if (isset($row['question']) && isset($row['answer'])) {
                    $question = trim($row['question']);
                    $answer = trim($row['answer']);
                    $faqDetails[] = $question . ':' . $answer;
                // $this->command->info('  - FAQ: ' . $question . ':' . $answer);
                }
            }
            if (!empty($this->finalProjectData)) {
             $this->finalProjectData->finalProjectData['faq'] = implode('$', $faqDetails);
            // $this->command->info('  - FAQs: ' . $this->finalProjectData->finalProjectData['faq']);
             } else {
                $this->command->error('FAQ found before any Basic Details.');
            }
            break;

   

    

                case 'Floor Plan Details':
                // $this->command->info(' Processing Floor Plan Details...');
                $floorPlanDetails = [];
                if (count($rows) > 1) { // Assuming the first row is the header
                    foreach ($rows as $row) {
                    $type = trim($row['type'] ?? null);
                    $areaString = trim($row['area'] ?? null);
                    $numericArea = null;

                    if ($areaString) {
                if (preg_match('/(\d[\d,.]*)/', $areaString, $matches)) {
                    $numericArea = str_replace(',', '', $matches[1]);
                }
                    }
                
                    if ($type || $numericArea) {
                $floorPlanDetails[] = [
                    'type' => $type,
                    'area' => $numericArea,
                ];

                // Optionally update main project data with first valid entries
                if (!empty($this->finalProjectData) && empty($this->finalProjectData->finalProjectData['area_from']) && $numericArea) {
                    $this->finalProjectData->finalProjectData['area_from'] = $numericArea;
                 
                }
                if (!empty($this->finalProjectData && $type)) {
                    $bedroomOptions = [];
                    if (preg_match_all('/(\d+)\s*(?:BR|Bedroom|BHK)/i', $type, $matches)) {
                        $bedroomOptions = array_map('intval', $matches[1]);
                    } elseif (preg_match('/(\d+)\s*(?:bedroom|BR|BHK)/i', $type, $matches)) {
                        $bedroomOptions = [intval($matches[1][0])];
                    }
                    if (!empty($bedroomOptions)) {
                        $this->finalProjectData->finalProjectData['all_bedroom_option'] = implode(',', array_unique($bedroomOptions));
                        // $this->command->info('  - Initial Bedroom Option from Floor Plan: ' . $this->finalProjectData['bedroom_option']);
                    }
                }
                    }
                    }
                }
            
                if (!empty($this->finalProjectData)) {
                    $this->finalProjectData->finalProjectData['floor_plan_details'] = json_encode($floorPlanDetails);
                    // $this->command->info('  - Floor Plan Details Data: ' . json_encode($floorPlanDetails));
                } else {
                    $this->command->warning('Floor Plan Details found before any Basic Details.');
                }
                break;
}
}

public function dispatchJobWithImages(array $projectDataForJob)
{
        // dump($this->subFolderName);
        // dump($this->subFolderId);
        // dump($this->imageFolderNameInDrive);
    $imagePaths = $this->fetchImagePathsFromDrive($this->service, $this->subFolderId, $this->subFolderName, $this->imageFolderNameInDrive);
        // $this->command->info("  Images:");
        // dd($imagePaths);
    $projectDataForJob['images'] = json_encode($imagePaths);
    $projectDataForJob['folder'] = $this->subFolderName;

    $this->command->info("  Data about to be dispatched:");
    // dd($projectDataForJob);

    if (!empty($projectDataForJob['project_title']) && !empty($projectDataForJob['developer_name'])) {
        $this->command->info("  Dispatching Job for: " . $projectDataForJob['project_title']);
        ProcessPropertyImport::dispatch($projectDataForJob);
    } else {
        $this->command->error("  Skipping job dispatch due to missing title or developer for: " . json_encode(array_intersect_key($projectDataForJob, array_flip(['project_title', 'developer_name']))));
    }
}

public function chunkSize(): int
{
    return 1000;
}




public function fetchImagePathsFromDrive($driveService, $projectFolderId, $folderName): array
{
    $imagePaths = [];
    $pageToken = null;
    
    do {
        $results = $driveService->files->listFiles([
            'q' => "'" . $projectFolderId . "' in parents and " .
                   "name contains 'important_link_' and " .
                   "mimeType contains 'image/' and " .
                   "trashed = false",
            'corpora' => 'allDrives',
            'includeItemsFromAllDrives' => true,
            'supportsAllDrives' => true,
            'fields' => 'nextPageToken, files(name, id, mimeType)',
            'pageToken' => $pageToken,
        ]);
        
        foreach ($results->getFiles() as $imageFile) {
            // Match files with pattern: important_link_<number>_<timestamp>.jpeg
            if (preg_match('/^important_link_\d+_\d+\.jpe?g$/i', $imageFile->getName())) {
                $imagePaths[] = [
                    'name' => $imageFile->getName(),
                    'id' => $imageFile->getId(),
                    'mimeType' => $imageFile->getMimeType(),
                    'path' => 'projects/' . $folderName . '/' . $imageFile->getName(),
                ];
            }
        }
        
        $pageToken = $results->getNextPageToken();
    } while ($pageToken !== null);

    // Optional: Sort images by their number (important_link_1, important_link_2, etc.)
    usort($imagePaths, function ($a, $b) {
        preg_match('/important_link_(\d+)_/', $a['name'], $matchesA);
        preg_match('/important_link_(\d+)_/', $b['name'], $matchesB);
        $numA = (int)($matchesA[1] ?? 0);
        $numB = (int)($matchesB[1] ?? 0);
        return $numA <=> $numB;
    });

    return $imagePaths;
}


// public function fetchImagePathsFromDrive($driveService, $projectFolderId, $folderName): array
// {
  
//     $imagePaths = [];
//     $results = $driveService->files->listFiles([
//         'q' => "'" . $projectFolderId . "' in parents and name contains 'media' and mimeType contains 'image/'",
//         'corpora' => 'allDrives',
//         'includeItemsFromAllDrives' => true,
//         'supportsAllDrives' => true,
//         'fields' => 'files(name, id)',
//     ]);
    
//     foreach ($results->getFiles() as $imageFile) {
//         if (preg_match('/^media\d+\.jpg$/i', $imageFile->getName())) { // Case-insensitive match for .jpg
//             $imagePaths[] = [
//                 'name' => $imageFile->getName(),
//                 'id' => $imageFile->getId(),
//                 'path' => 'projects/' . $folderName . '/' . $imageFile->getName(),
//             ];
//         }
//     }

//     return $imagePaths;
// }


public function skipsEmptyRows(): bool
{
    return true;
}
}