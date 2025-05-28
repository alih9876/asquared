<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Offer;
use Assets;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;

use EmailHandler;
use Illuminate\Support\Facades\Cache;
use Botble\Contact\Http\Requests\ContactRequestApi;
use Botble\Contact\Repositories\Interfaces\ContactInterface;
use Botble\RealEstate\Http\Requests\ConsultRequestApi;
use Botble\RealEstate\Repositories\Interfaces\ConsultInterface;

use Botble\ACL\Repositories\Interfaces\UserInterface;
use Botble\Slug\Repositories\Interfaces\SlugInterface;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Illuminate\Support\Facades\File;

use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetInterface;
use Botble\Dashboard\Repositories\Interfaces\DashboardWidgetSettingInterface;
use Exception;
use SlugHelper;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Intervention\Image\Facades\Image as Image;
use Illuminate\View\View;
use Auth;
use DB;
use Botble\RealEstate\Models\Property;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\Testimonial;
use Botble\RealEstate\Models\Investor;
use Botble\Page\Models\Page;
use Botble\Slug\Models\Slug;
use Botble\Base\Models\MetaBox;
use Botble\RealEstate\Models\PropertyTempImages;
use Botble\RealEstate\Models\DubaiLocations;

use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Feature;
use Session;
use Theme;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\InvestorInterface;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\Page\Repositories\Interfaces\PageInterface;
use Illuminate\Contracts\Auth\Guard;
use Botble\RealEstate\Http\Requests\PropertyRequest;
use Botble\RealEstate\Imports\PropertiesImport;
use Botble\RealEstate\Imports\ProjectImport;
use Botble\RealEstate\Imports\InvestorImport;
use Botble\Dashboard\Http\Controllers\DashboardController;
use Maatwebsite\Excel\Facades\Excel;


class AddUpdatedBannerImage extends Command
{
    protected $signature = 'banner:add';
    protected $description = 'Add Updated Banner Image';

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
        // Projects
        $projects = Project::whereNull('banner_image_updated')->orderBy('id','DESC')->get();
        if(!$projects->isEmpty()){
            foreach ($projects as $key => $project) {
                if($project->images){
                    $originalPath = public_path('storage/' . $project->image);
                    // $originalPath = get_image_url($project->image);
                      if (File::exists($originalPath)) {
                        $updatedPath =  DashboardController::generate_banner_image($project->image);
                        // Save the new path to DB
                        if ($updatedPath) {
                            $project->banner_image_updated = $updatedPath;
                            $project->save();
                        }
                    }
                }  
            }
        }



        //  // Investors
        // $investors = Investor::whereNull('banner_image_updated')->get();
        // if(!$investors->isEmpty()){
        //     foreach ($investors as $key => $investor) {
        //         if($investor->banner_image){
        //             $originalPath = public_path('storage/' . $investor->banner_image);
        //               if (File::exists($originalPath)) {
        //                 $updatedPath =  DashboardController::generate_banner_image($project->main_image);
        //                 // Save the new path to DB
        //                 if ($updatedPath) {
        //                     $project->banner_image_updated = $updatedPath;
        //                     $project->save();
        //                 }
        //             }
        //         }  
        //     }
        // }
        
        $this->error('Done');
    }
}
