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
use App\Imports\SharedPropertyData;

class PropertyDataImport implements ToCollection, WithHeadingRow, WithMultipleSheets, WithChunkReading, SkipsEmptyRows, SkipsUnknownSheets
{
    protected $subFolderName;
    protected $service;
    protected $subFolderId;
    protected $imageFolderNameInDrive;
    protected $excelFile;
    protected $command;
    // protected $currentSheetTitle;
    protected SharedPropertyData $finalPropertyData;
    protected $excelFilePath;
    // protected $finalPropertyData = [];

    protected $propertyData = []; // To store data across sheets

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
        // 'description',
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


    public function __construct($subFolderName, $service, $subFolderId, $imageFolderNameInDrive, $excelFile, $command, $currentSheetTitle = null,SharedPropertyData $sharedData = null, $localFilePath = null)
    {
        $this->subFolderName = $subFolderName;
        $this->service = $service;
        $this->subFolderId = $subFolderId;
        $this->imageFolderNameInDrive = $imageFolderNameInDrive;
        $this->excelFile = $excelFile;
        $this->command = $command;
        $this->finalPropertyData = $sharedData ?? new SharedPropertyData();
        $this->currentSheetTitle = $currentSheetTitle;
        $this->localFilePath = $localFilePath;
    }

    public function setCurrentSheetTitle(string $title)
    {
        $this->currentSheetTitle = $title;
        return $this;
    }

    public function getFinalPropertyData(): ?array { 
        // $this->command->info("Here is final property data"); 
        return $this->finalPropertyData->finalPropertyData; 
    }

    




    public function sheets(): array
    {
        // dd($this->excelFile);
        $spreadsheet = IOFactory::load($this->localFilePath);
    $sheetNames = $spreadsheet->getSheetNames();

    $sheets = [];

    $sheetMap = [
        'Basic Details',
        'Amenities',
        'Floor Plan Details',
        'Payment Plans',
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
                $this->finalPropertyData,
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
                $this->finalPropertyData
            ),
            'Amenities' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Amenities',
                $this->finalPropertyData
            ),
            'Floor Plan Details' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Floor Plan Details',
                $this->finalPropertyData
            ),
            'Payment Plans' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'Payment Plans',
                $this->finalPropertyData
            ),
            'FAQ' => new self(
                $this->subFolderName,
                $this->service,
                $this->subFolderId,
                $this->imageFolderNameInDrive,
                $this->excelFile,
                $this->command,
                'FAQ',
                $this->finalPropertyData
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

            $propertyData = array_fill_keys($this->expectedKeys, null);

            $details = $rows->pluck('value', 'detail')->toArray();

            $propertyData['developer_name'] = trim($details['Developer'] ?? null);
            // $this->command->info('  - Developer: ' . $propertyData['developer_name']);
            $propertyData['location'] = trim($details['AreaName'] ?? $details['Location'] ?? null);
            // $this->command->info('  - Location: ' . $propertyData['location']);
            $propertyData['property_title'] = trim($details['ProjectName'] ?? null);
            // $this->command->info('  - Property Title: ' . $propertyData['property_title']);
            $propertyData['name'] = $propertyData['property_title'];
            $propertyData['subcommunity'] = $propertyData['property_title'];
            $propertyData['property_type'] = trim($details['PropertyType'] ?? null);
            // $this->command->info('  - Property Type: ' . $propertyData['property_type']);
            $propertyData['starting_price'] = trim($details['StartingPrice'] ?? null);
            // $this->command->info('  - Starting Price: ' . $propertyData['starting_price']);
        // Assuming Bedrooms might be directly under a 'detail' key
            $propertyData['bedroom_option'] = trim($details['Bedrooms'] ?? null);
            // $this->command->info('  - Bedroom Option: ' . $propertyData['bedroom_option']);
            $propertyData['completion_date'] = trim($details['Handover'] ?? null);
            // $this->command->info('  - Completion Date: ' . $propertyData['completion_date']);
            $propertyData['payment_plans'] = trim($details['Payment Plan'] ?? null);
            // $this->command->info('  - Payment Plans: ' . $propertyData['payment_plans']);

            $propertyData['banner_image'] = trim($details['ImageLink'] ?? null);
            // $this->command->info('  - Banner: ' . $propertyData['banner_image']);

            $propertyData['all_basic'] = json_encode($details);


            if (isset($details['Lat,Lng'])) {
                $coords = explode(',', trim($details['Lat,Lng']));
                if (count($coords) == 2) {
                    $propertyData['longitude'] = trim($coords[1]) . ',' . trim($coords[0]);
                    // $this->command->info('  - Longitude: ' . $propertyData['longitude']);
                }
            }
            $propertyData['purpose'] = 'Sale';
            // $this->command->info('  - Purpose: Sale');
            $propertyData['completion_status'] = 'off_plan';
            // $this->command->info('  - Completion Status: off_plan');

            $floorPlans = [];
            $brochures = [];

            // $this->command->info('  - Fetching floor plans from Google Drive...');
            $floorPlanResults = $this->service->files->listFiles([
                'q' => "'" . $this->subFolderId . "' in parents and name contains 'floorplan' and (mimeType = 'application/pdf' or mimeType contains 'image/')",
                'corpora' => 'allDrives',
                'includeItemsFromAllDrives' => true,
                'supportsAllDrives' => true,
    'fields' => 'files(name, id)', // Include 'id'
]);
            foreach ($floorPlanResults->getFiles() as $file) {
                $floorPlans[] = ['name' => $file->getName(), 'id' => $file->getId()];
                // $this->command->info('    - Found floor plan: ' . $file->getName() . ' (ID: ' . $file->getId() . ')');
            }
            $propertyData['floor_plans'] = !empty($floorPlans) ? json_encode($floorPlans) : null;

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
                // $this->command->info('    - Found brochure file: ' . $file->getName() . ' (ID: ' . $file->getId() . ')');
            }
            $propertyData['brochures'] = !empty($brochureFiles) ? json_encode($brochureFiles) : null;


            $this->propertyData = $propertyData; 
            $this->finalPropertyData->finalPropertyData = $propertyData;
        // $this->dispatchJobWithImages($this->propertyData);
    // }
            break;

// ... (rest of your collection() method for other sheets - these should remain largely the same as they process rows with headers) ...
            case 'FAQ':
            // $this->command->info(' Processing FAQ...');
        // dump($this->finalPropertyData);
            $faqDetails = [];
            foreach ($rows as $row) {
                if (isset($row['question']) && isset($row['answer'])) {
                    $question = trim($row['question']);
                    $answer = trim($row['answer']);
                    $faqDetails[] = $question . ':' . $answer;
                // $this->command->info('  - FAQ: ' . $question . ':' . $answer);
                }
            }
            if (!empty($this->finalPropertyData)) {
             $this->finalPropertyData->finalPropertyData['faq'] = implode('$', $faqDetails);
            // $this->command->info('  - FAQs: ' . $this->finalPropertyData->finalPropertyData['faq']);
         } else {
            $this->command->error('FAQ found before any Basic Details.');
        }
        break;

        case 'Amenities':
        // $this->command->info(' Processing Amenities...');
        // dump($this->finalPropertyData);
        $amenitiesList = $rows->skip(1)->flatten()->filter()->implode('$');
        // if (!empty($this->propertyData)) {
        $this->finalPropertyData->finalPropertyData['amenities'] = $amenitiesList;
            // $this->command->info('  - Amenities: ' . json_encode($this->finalPropertyData->finalPropertyData['amenities'])) ;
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
                if (!empty($this->finalPropertyData)) {
                    $this->finalPropertyData->finalPropertyData['all_payment_plans'] = implode('$', $paymentPlanDetails);
                    // $this->command->info('  - Payment Plans: ' . $this->finalPropertyData->finalPropertyData['all_payment_plans']);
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

                // Optionally update main property data with first valid entries
                if (!empty($this->finalPropertyData) && empty($this->finalPropertyData->finalPropertyData['area_from']) && $numericArea) {
                    $this->finalPropertyData->finalPropertyData['area_from'] = $numericArea;
                    $this->finalPropertyData->finalPropertyData['square'] = $numericArea;
                    // $this->command->info('  - Initial Area from Floor Plan: ' . $this->finalPropertyData['area_from']);
                }
                if (!empty($this->finalPropertyData && $type)) {
                    $bedroomOptions = [];
                    if (preg_match_all('/(\d+)\s*(?:BR|Bedroom|BHK)/i', $type, $matches)) {
                        $bedroomOptions = array_map('intval', $matches[1]);
                    } elseif (preg_match('/(\d+)\s*(?:bedroom|BR|BHK)/i', $type, $matches)) {
                        $bedroomOptions = [intval($matches[1][0])];
                    }
                    if (!empty($bedroomOptions)) {
                        $this->finalPropertyData->finalPropertyData['all_bedroom_option'] = implode(',', array_unique($bedroomOptions));
                        // $this->command->info('  - Initial Bedroom Option from Floor Plan: ' . $this->finalPropertyData['bedroom_option']);
                    }
                }
            }
        }
    }
 
    if (!empty($this->finalPropertyData)) {
        $this->finalPropertyData->finalPropertyData['floor_plan_details'] = json_encode($floorPlanDetails);
        // $this->command->info('  - Floor Plan Details Data: ' . json_encode($floorPlanDetails));
    } else {
        $this->command->warning('Floor Plan Details found before any Basic Details.');
    }
    break;
}
}

public function dispatchJobWithImages(array $propertyDataForJob)
{
        // dump($this->subFolderName);
        // dump($this->subFolderId);
        // dump($this->imageFolderNameInDrive);
    $imagePaths = $this->fetchImagePathsFromDrive($this->service, $this->subFolderId, $this->subFolderName, $this->imageFolderNameInDrive);
        // $this->command->info("  Images:");
        // dd($imagePaths);
    $propertyDataForJob['images'] = json_encode($imagePaths);
    $propertyDataForJob['folder'] = $this->subFolderName;

    $this->command->info("  Data about to be dispatched:");
    // dd($propertyDataForJob);

    if (!empty($propertyDataForJob['property_title']) && !empty($propertyDataForJob['developer_name'])) {
        $this->command->info("  Dispatching Job for: " . $propertyDataForJob['property_title']);
        ProcessPropertyImport::dispatch($propertyDataForJob);
    } else {
        $this->command->error("  Skipping job dispatch due to missing title or developer for: " . json_encode(array_intersect_key($propertyDataForJob, array_flip(['property_title', 'developer_name']))));
    }
}

public function chunkSize(): int
{
    return 1000;
}

public function fetchImagePathsFromDrive($driveService, $propertyFolderId, $folderName): array
{
    $imagePaths = [];
    $results = $driveService->files->listFiles([
        'q' => "'" . $propertyFolderId . "' in parents and name contains 'media' and mimeType contains 'image/'",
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