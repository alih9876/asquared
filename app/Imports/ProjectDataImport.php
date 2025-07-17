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

class ProjectDataImport implements ToCollection, WithHeadingRow, WithMultipleSheets, WithChunkReading, SkipsEmptyRows, SkipsUnknownSheets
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
        'property_title',
        'property_type',
        'banner_image',
        'starting_price',
        'price_per_sqft',
        'area_from',
        'bedroom_option',
        'dld_waiver',
        'service_fee_waiver',
        'completion_date',
        'amenities',
        'images',
        'folder',
        'total_installments',
        'installment_details',
        'milestone',
        'milestone_due_on',
        'milestone_payment',
        'floor_plans',
        'brochures',
        'payment_plans',
        'video',
        'longitude',
        'xml_feed',
        'generic_feed',
        'living_type',
        'unit_number',
        'purpose',
        'status',
        'completion_status',
        'square',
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
        'Floor Plan Details',
        'Payment Plans',
         'Unit Plans',
          'Important Links',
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

        /*return [
            'Basic Details' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Basic Details',
                $this->finalProjectData
            ),
            'Amenities' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Amenities',
                $this->finalProjectData
            ),
            'Floor Plan Details' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Floor Plan Details',
                $this->finalProjectData
            ),
            'Payment Plans' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Payment Plans',
                $this->finalProjectData
            ),
            'FAQ' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'FAQ',
                $this->finalProjectData
            ),

        ];*/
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

            $details = $rows->pluck('value', 'detail')->toArray();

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



            $projectData['property_title'] = $detailsProjectName;
            $projectData['name'] = $projectData['property_title'];
            $projectData['subcommunity'] = $projectData['property_title'];
            $projectData['developer_name'] = $detailsDeveloperName;
            $projectData['description'] = $detailsDescription;
            $projectData['location'] = $detailsLocation;
            $projectData['property_type'] = $detailsPropertyType;
            $projectData['starting_price'] = $detailsPrice;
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
            $brochureResults = $this->service->files->listFiles([
                            'q' => "'" . $this->subFolderId . "' in parents and name contains 'file' and (mimeType = 'application/pdf' or mimeType contains 'image/')",
                            'corpora' => 'allDrives',
                            'includeItemsFromAllDrives' => true,
                            'supportsAllDrives' => true,
                'fields' => 'files(name, id)', // Include 'id'
            ]);
            $brochureFiles = [];
            foreach ($brochureResults->getFiles() as $file) {
                $brochureFiles[] = ['name' => $file->getName(), 'id' => $file->getId()];
               
            }
            $projectData['brochures'] = !empty($brochureFiles) ? json_encode($brochureFiles) : null;


            if(isset($details['Handover'])){
                $detailsCompletionDate = trim($details['Handover']);
            }
            else{
                $detailsCompletionDate = null;
            }
            $projectData['completion_date'] = $detailsCompletionDate;

            if(isset($details['Payment Plan'])){
                $detailsPaymentPlans = trim($details['Payment Plan']);
            }
            else{
                $detailsPaymentPlans = null;
            }
            $projectData['payment_plans'] = $detailsPaymentPlans;


            if(isset($details['Bedrooms'])){
                $detailsBedrooms = trim($details['Bedrooms']);
            }
            else{
                $detailsBedrooms = null;
            }
            $projectData['bedroom_option'] = $detailsBedrooms;
            $projectData['all_basic'] = json_encode($details);
            $projectData['purpose'] = 'Sale';
            $projectData['completion_status'] = 'off_plan';
            $floorPlanResults = $this->service->files->listFiles([
                            'q' => "'" . $this->subFolderId . "' in parents and name contains 'floorplan' and (mimeType = 'application/pdf' or mimeType contains 'image/')",
                            'corpora' => 'allDrives',
                            'includeItemsFromAllDrives' => true,
                            'supportsAllDrives' => true,
                'fields' => 'files(name, id)', // Include 'id'
            ]);
            foreach ($floorPlanResults->getFiles() as $file) {
                $floorPlans[] = ['name' => $file->getName(), 'id' => $file->getId()];
            }
            $projectData['floor_plans'] = !empty($floorPlans) ? json_encode($floorPlans) : null;

            $this->projectData = $projectData; 
            $this->finalProjectData->finalProjectData = $projectData;
   
            break;

// ... (rest of your collection() method for other sheets - these should remain largely the same as they process rows with headers) ...
            case 'FAQ':
            // $this->command->info(' Processing FAQ...');
        // dump($this->finalProjectData);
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

        case 'Amenities':
        // $this->command->info(' Processing Amenities...');
        // dump($this->finalProjectData);
        $amenitiesList = $rows->skip(1)->flatten()->filter()->implode('$');
        // if (!empty($this->projectData)) {
        $this->finalProjectData->finalProjectData['amenities'] = $amenitiesList;
            // $this->command->info('  - Amenities: ' . json_encode($this->finalProjectData->finalProjectData['amenities'])) ;
        // } else {
            // $this->command->error('Amenities found before any Basic Details.');
        // }
        break;

        case 'Payment Plans':
        // $this->command->info(' Processing Payment Plans...');
                // dump($rows);
        $paymentPlanDetails = [];
                foreach ($rows as $rowCollection) { // Iterate through the outer Collection
                    if ($rowCollection instanceof \Illuminate\Support\Collection && $rowCollection->has('percentage') && $rowCollection->has('description')) {
                        $percentage = trim($rowCollection->get('percentage'));
                        $description = trim($rowCollection->get('description'));
                        $paymentPlanDetails[] = $percentage . ':' . $description;
            // $this->command->info('  - Payment Plan Detail: ' . $percentage . ':' . $description);
                    }
                }
                // dump($paymentPlanDetails);
                if (!empty($this->finalProjectData)) {
                    $this->finalProjectData->finalProjectData['all_payment_plans'] = implode('$', $paymentPlanDetails);
                    // $this->command->info('  - Payment Plans: ' . $this->finalProjectData->finalProjectData['all_payment_plans']);
                } else {
                    $this->command->error('Payment Plans found before any Basic Details.');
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
                    $this->finalProjectData->finalProjectData['square'] = $numericArea;
                    // $this->command->info('  - Initial Area from Floor Plan: ' . $this->finalProjectData['area_from']);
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

    if (!empty($projectDataForJob['property_title']) && !empty($projectDataForJob['developer_name'])) {
        $this->command->info("  Dispatching Job for: " . $projectDataForJob['property_title']);
        ProcessPropertyImport::dispatch($projectDataForJob);
    } else {
        $this->command->error("  Skipping job dispatch due to missing title or developer for: " . json_encode(array_intersect_key($projectDataForJob, array_flip(['property_title', 'developer_name']))));
    }
}

public function chunkSize(): int
{
    return 1000;
}

public function fetchImagePathsFromDrive($driveService, $projectFolderId, $folderName): array
{
    $imagePaths = [];
    $results = $driveService->files->listFiles([
        'q' => "'" . $projectFolderId . "' in parents and name contains 'media' and mimeType contains 'image/'",
        'corpora' => 'allDrives',
        'includeItemsFromAllDrives' => true,
        'supportsAllDrives' => true,
        'fields' => 'files(name, id)',
    ]);

    foreach ($results->getFiles() as $imageFile) {
        if (preg_match('/^media\d+\.jpg$/i', $imageFile->getName())) { // Case-insensitive match for .jpg
            $imagePaths[] = [
                'name' => $imageFile->getName(),
                'id' => $imageFile->getId(),
                'path' => 'properties/' . $folderName . '/' . $imageFile->getName(),
            ];
        }
    }

    return $imagePaths;
}


public function skipsEmptyRows(): bool
{
    return true;
}
}