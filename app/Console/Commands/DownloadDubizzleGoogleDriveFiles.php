<?php

namespace App\Console\Commands;

use Google_Client;
use Google_Service_Drive;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
// use App\Imports\PropertyDataImport;
use App\Imports\ProjectDataImportDubizzle;
use App\Jobs\ProcessProjectImport;
use Google\Service\Drive\DriveFile;
use Google_Service_Sheets;
use Illuminate\Support\Str;
use DOMDocument;
class DownloadDubizzleGoogleDriveFiles extends Command
{
    protected $signature = 'google:download-dubizzle-files';
    protected $gClient;
    protected $description = 'Download Dubizzle Excel files from Google Drive and process them';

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


        $dubizzleFolderId = $this->findDubizzleFolder($driveService);
        if (!$dubizzleFolderId) {
            return;
        }

     
        $this->processSubFolders($driveService, $dubizzleFolderId);

        $this->info('Finished processing Google Drive files.');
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

    private function findDubizzleFolder(Google_Service_Drive $driveService): ?string
    {
      
        // $this->info("Searching for OPR folder in 'Shared with me'...");
        $results = $driveService->files->listFiles([
            'q' => "name = 'DubbizleData' and mimeType = 'application/vnd.google-apps.folder' and sharedWithMe",
            'corpora' => 'allDrives',
            'includeItemsFromAllDrives' => true,
            'supportsAllDrives' => true,
            'fields' => 'files(id, name)',
        ]);

      
        foreach ($results->getFiles() as $file) {
            if ($file->getName() == 'DubbizleData') {
                // $this->info("Found OPR Folder: " . $file->getName() . " (ID: " . $file->getId() . ")");
                return $file->getId();
            }
        }

        $this->error("Dubizzle folder not found in 'Shared with me'!");
        return null;
    }

    private function findExtractedDataFolder(Google_Service_Drive $driveService, string $dubizzleFolderId): ?string
    {
        // $this->info("Searching for Extracted Data folder inside OPR (ID: $dubizzleFolderId)...");
        $results = $driveService->files->listFiles([
            'q' => "'$dubizzleFolderId' in parents and name = 'ExtractedData' and mimeType = 'application/vnd.google-apps.folder'",
            'corpora' => 'allDrives',
            'includeItemsFromAllDrives' => true,
            'supportsAllDrives' => true,
            'fields' => 'files(id, name)',
        ]);

        foreach ($results->getFiles() as $file) {
            if ($file->getName() == 'ExtractedData') {
                // $this->info("Found Extracted Data Folder: " . $file->getName() . " (ID: " . $file->getId() . ")");
                return $file->getId();
            }
        }

        $this->error("Extracted Data folder not found inside OPR!");
        return null;
    }

    private function processSubFolders(Google_Service_Drive $driveService, string $extractedDataFolderId): void
    {
        $pageToken = null;
        do {
           
            $folderResults = $driveService->files->listFiles([
                'q' => "'" . $extractedDataFolderId . "' in parents and mimeType = 'application/vnd.google-apps.folder' and trashed = false",
                'corpora' => 'allDrives',
                'includeItemsFromAllDrives' => true,
                'supportsAllDrives' => true,
                'fields' => 'nextPageToken, files(id, name)',
                'pageToken' => $pageToken, // Add the pageToken
            ]);
         
            foreach ($folderResults->getFiles() as $subFolder) {
                $this->info("Processing folder: " . $subFolder->getName() . " [ID: " . $subFolder->getId() . "]");
                $subFolderName = $subFolder->getName();
                $subFolderId = $subFolder->getId();
                // $excelFileName = $subFolderName . '_details' . '.xlsx';
                $imageFolderNameInDrive = 'images';





                // ////////////////////////////////////////////////////////////////////
                //     $filePageToken = null;
                //     do {
                //         // Query to find all NON-FOLDER files in current subfolder
                //         $fileQuery = "'" . $subFolder->getId() . "' in parents and " .
                //                       "mimeType != 'application/vnd.google-apps.folder' and " .
                //                       "trashed = false";
                    
                //         $fileResults = $driveService->files->listFiles([
                //             'q' => $fileQuery,
                //             'corpora' => 'allDrives',
                //             'includeItemsFromAllDrives' => true,
                //             'supportsAllDrives' => true,
                //             'fields' => 'nextPageToken, files(id, name, mimeType)',
                //             'pageToken' => $filePageToken,
                //         ]);
                    
                //         foreach ($fileResults->getFiles() as $file) {
                //             $this->info(sprintf(
                //                 "→ Found file: %s (ID: %s, Type: %s)",
                //                 $file->getName(),
                //                 $file->getId(),
                //                 $file->getMimeType()
                //             ));
                //         }
                    
                //         $filePageToken = $fileResults->getNextPageToken();
                //     } while ($filePageToken);
                // /////////////////////////////////////////////////////////////////////
            

                // Search for ALL Excel files in the subfolder
                $excelFileResults = $driveService->files->listFiles([
                    'q' => "'$subFolderId' in parents and mimeType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' and trashed = false",
                    'corpora' => 'allDrives',
                    'includeItemsFromAllDrives' => true,
                    'supportsAllDrives' => true,
                    'fields' => 'files(id, name, webContentLink)',
                ]);
                $excelFile = null;
                 // First try to find any .xlsx file
                foreach ($excelFileResults->getFiles() as $file) {
                    if (preg_match('/\.xlsx$/i', $file->getName())) {
                        $excelFile = $file;
                        break;
                    }
                }

                // If no .xlsx found, then look for _details.xlsx
                if (!$excelFile) {
                    foreach ($excelFileResults->getFiles() as $file) {
                        if (preg_match('/_details\.xlsx$/i', $file->getName())) {
                            $excelFile = $file;
                            break;
                        }
                    }
                }
                if ($excelFile) {
                    try {
                        $localFilePath = $this->downloadExcelFile($driveService, $excelFile);
                        $this->importExcelData($localFilePath, $subFolderName, $driveService, $subFolderId, $imageFolderNameInDrive, $excelFile);
                        Storage::delete($localFilePath);
                    }  
                    catch (\Maatwebsite\Excel\Exceptions\LaravelExcelException $e) {
                        $this->error("Error importing Excel file " . $excelFile->getName() . ": " . $e->getMessage());
                    } catch (\Exception $e) {
                         dd($e);
                        $this->error("An unexpected error occurred: " . $e->getMessage());
                    }
                }
                else {
                    $this->error("No Excel file found in folder '$subFolderName' (ID: $subFolderId)");
                }

            }

            $pageToken = $folderResults->getNextPageToken(); // Get the next page token
        } while ($pageToken !== null); // Continue as long as there's a next page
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

    private function importExcelData(string $localFilePath, string $subFolderName, Google_Service_Drive $driveService, string $subFolderId, string $imageFolderNameInDrive, \Google_Service_Drive_DriveFile $excelFile): void
    {
        $this->info("Processing Excel file: " . $localFilePath);
        $import = new ProjectDataImportDubizzle($subFolderName, $driveService, $subFolderId, $imageFolderNameInDrive, $excelFile, $this, null, null, $localFilePath);
        Excel::import($import, $localFilePath);
        $this->info("Processing Completed for file: " . $localFilePath);
      
        $finalProjectData = $import->getfinalProjectData();
     
        if ($finalProjectData) {
          
            $imagePaths = $import->fetchImagePathsFromDrive($driveService, $subFolderId, $subFolderName);
            $finalProjectData['images'] = json_encode($imagePaths);
            $finalProjectData['folder'] = $subFolderName;

            try {

        // Fetch property description from Google Drive
                // $this->info("Going for description ");
                $description = $this->fetchPropertyDescription(
                    $driveService,
                    $this->gClient,
                    $finalProjectData['developer_name'] ?? null,
                    $finalProjectData['project_title'] ?? null
                );

                if ($description) {
                    // $this->info("found for description ");
                    $finalProjectData['description'] = $description;
                    // dump($description);
                }else{
                    $this->error("not found description ");
                }


            } catch (\Exception $e) {
                $this->error('Failed for description ' . $e->getMessage());
                throw $e;
            }

        


        // if (!empty($finalProjectData['project_title']) && !empty($finalProjectData['developer_name'])) {
            $this->info("Dispatching Job for: " . $finalProjectData['project_title']);
            ProcessProjectImport::dispatch($finalProjectData,  $subFolderName,$subFolderId);
            $this->info("Dispatched for file: ". $finalProjectData['project_title']);

            // exit;
        // } else {
        //     $this->error("Skipping job dispatch due to missing title or developer for: " . json_encode(array_intersect_key($finalProjectData, array_flip(['project_title', 'developer_name']))));
        // }
        } else {
            $this->error('No basic property data found.');
        }
        /*
        $import = Excel::import(
            new PropertyDataImport(
                $subFolderName,
                $driveService,
                $subFolderId,
                $imageFolderNameInDrive,
                $excelFile,
                $this
            ),
            $localFilePath
        );*/
    }

    protected function fetchPropertyDescription(
        Google_Service_Drive $driveService,
        Google_Client $client,
        ?string $developerName,
        ?string $projectTitle
    ): ?string {
        if (!$developerName || !$projectTitle) {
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
                        $titleToMatch = strtolower(str_replace([' by ' . strtolower($developerName)], '', strtolower($projectTitle)));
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
}