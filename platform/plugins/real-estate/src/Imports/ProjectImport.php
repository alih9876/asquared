<?php

namespace Botble\RealEstate\Imports;

// use Botble\RealEstate\Models\property;   
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
/*use Botble\RealEstate\Models\Category;

use Botble\RealEstate\Models\Feature;
use Illuminate\Http\Request;
use Botble\Base\Events\CreatedContentEvent;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;*/



use App\Offer;
use Assets;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Botble\Base\Events\BeforeEditContentEvent;
use Maatwebsite\Excel\Concerns\ToCollection;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;

use Botble\ACL\Repositories\Interfaces\UserInterface;
use Botble\Base\Http\Controllers\BaseController;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Botble\Base\Http\Responses\BaseHttpResponse;

use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetInterface;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetSettingInterface;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Intervention\Image\Facades\Image as Image;
use Illuminate\View\View;
use Auth;
use DB;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\PropertyTempImages;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\Categories;
use Botble\RealEstate\Models\PropertyCategories;

use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Feature;
use Session;
use Illuminate\Contracts\Auth\Guard;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use File;
use App\Jobs\ProcessPropertyImport;
use App\Jobs\ProcessProjectImport;
use Illuminate\Support\Facades\Cache;

// use DB;
class ProjectImport implements ToCollection, WithHeadingRow, SkipsEmptyRows, SkipsOnFailure
{

    use Importable, SkipsFailures;

  
    protected $inserted = 0;
    protected $updated = 0;
    protected $rejected = 0;
    protected $importId;


    public function __construct()
    {
        // Generate a unique ID for this import process
        $this->importId = uniqid('import_');
    }



    function get_http_response_code($url) {
        if(empty($url) || $url == 'N/A')
            return "404";
        try{
            $headers = get_headers($url);
            $abc = substr($headers[0], 9, 3);
            // echo $url;
            // echo $abc;
            return $abc;
        }catch(Exception $e){
            //dd($e);
        }
        
    }

    function curl_get_contents($url)
    {
       $browser = $_SERVER['HTTP_USER_AGENT'];
       $ch = curl_init();

       $header[0] = "Accept: text/xml,application/xml,application/xhtml+xml,";
       $header[0] .= "text/html;q=0.9,text/plain;q=0.8,image/png,*/*;q=0.5";
       $header[] = "Cache-Control: max-age=0";
       $header[] = "Connection: keep-alive";
       $header[] = "Keep-Alive: 300";
       $header[] = "Accept-Charset: ISO-8859-1,utf-8;q=0.7,*;q=0.7";
       $header[] = "Accept-Language: en-us,en;q=0.5";
        $header[] = "Pragma: "; // browsers keep this blank.

        curl_setopt($ch, CURLOPT_REFERER, 'http://www.voirfilms.info');
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_USERAGENT, $browser);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // curl_setopt($ch, CURLOPT_REFERER, $ref);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_AUTOREFERER, false);
        $html = curl_exec($ch);
        curl_close ($ch);
        return $html;
    }


    public function collection(Collection $rows)
    {
        // Initialize counts in cache
        Cache::put($this->importId, [
            'inserted' => 0,
            'updated' => 0,
            'rejected' => 0,
            'total' => $rows->count(),
            'processed' => 0,
        ], now()->addHours(1));

        foreach ($rows as $row) {
            // Dispatch a job for each row
            ProcessProjectImport::dispatch($row->toArray(), $this->importId);
        }
    }






    /**
     * Define chunk size for reading the Excel file.
     *
     * @return int
     */
    // public function chunkSize(): int
    // {
    //     return 100; // Process 100 rows at a time
    // }



    // Increment counters (called from the job)
    public static function incrementCounter($importId, $type)
    {
        $stats = Cache::get($importId, [
            'inserted' => 0,
            'updated' => 0,
            'rejected' => 0,
            'total' => 0,
            'processed' => 0,
        ]);

        if ($type === 'inserted') {
            $stats['inserted']++;
        } elseif ($type === 'updated') {
            $stats['updated']++;
        } elseif ($type === 'rejected') {
            $stats['rejected']++;
        }

        $stats['processed']++;
        Cache::put($importId, $stats, now()->addHours(1));
    }



    // Get import statistics
    public function getStats()
    {
        return Cache::get($this->importId, [
            'inserted' => 0,
            'updated' => 0,
            'rejected' => 0,
            'total' => 0,
            'processed' => 0,
        ]);
    }


    // Get import ID
    public function getImportId()
    {
        return $this->importId;
    }

    // Utility methods for compatibility with your reference code
    public function getTotal()
    {
        return $this->getStats()['total'];
    }


    public function getCount()
    {
        $stats = $this->getStats();
        return $stats['inserted'] + $stats['updated'];
    }

    public function getCreatedInvestorsCount()
    {
        return $this->getStats()['inserted'];
    }

    public function getUpdatedInvestorsCount()
    {
        return $this->getStats()['updated'];
    }

    public function getError()
    {
        return $this->getStats()['rejected'];
    }



    // Placeholder methods for compatibility (if needed)
    public function getCreatedInvestors()
    {
        return [];
    }

    public function getUpdatedInvestors()
    {
        return [];
    }


    public function getMessage()
    {
        $stats = $this->getStats();
        return "Import completed: {$stats['inserted']} inserted, {$stats['updated']} updated, {$stats['rejected']} rejected.";
    }


}