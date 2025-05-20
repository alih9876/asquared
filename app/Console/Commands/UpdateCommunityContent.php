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
use Maatwebsite\Excel\Facades\Excel;

class UpdateCommunityContent extends Command
{
    protected $signature = 'community:update-content';
    protected $description = 'Update Community Content';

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
        // $communities = DubaiLocations::orderBy('id','DESC')->get();
        $communities1 = DubaiLocations::whereNotNull('content')->whereNull('subcommunity')->whereNull('property')->orderBy('id','DESC')->get();
        $communities2 = DubaiLocations::whereNotNull('content')->whereNotNull('subcommunity')->whereNull('property')->orderBy('id','DESC')->get();
        $communities3 = DubaiLocations::whereNotNull('content')->whereNotNull('subcommunity')->whereNotNull('property')->orderBy('id','DESC')->get();
        if(!$communities1->isEmpty()){
            foreach ($communities1 as $key => $comm) {
                    $checkSlug = Slug::where('reference_id',$comm->id)->where('reference_type','Botble\RealEstate\Models\DubaiLocations')->first();
                    if($checkSlug){
                        continue;
                    }
                    else
                    {
                        $newSlug = new Slug;
                     
                        if($comm->property == "" || $comm->property == " "){
                            if($comm->subcommunity == "" || $comm->subcommunity == " "){
                                if($comm->community == "" || $comm->community == " "){
                                    continue;
                                }
                                else{
                                    $newSlug->key = Str::slug($comm->community);
                                }
                            }
                            else{
                                $newSlug->key = Str::slug($comm->community);
                            }    
                        }
                        else{
                            $newSlug->key = Str::slug($comm->community);
                        }
                       
                        $newSlug->reference_id = $comm->id;
                        $newSlug->reference_type = 'Botble\RealEstate\Models\DubaiLocations';
                        $newSlug->prefix = 'communities';
                        $newSlug->created_at = Carbon::now();
                        $newSlug->save();
                    }
            }
        }
        if(!$communities2->isEmpty()){
            foreach ($communities2 as $key => $comm) {
                    $checkSlug = Slug::where('reference_id',$comm->id)->where('reference_type','Botble\RealEstate\Models\DubaiLocations')->first();
                    if($checkSlug){
                        continue;
                    }
                    else
                    {
                        $newSlug = new Slug;
                        if($comm->property == "" || $comm->property == " "){
                            if($comm->subcommunity == "" || $comm->subcommunity == " "){
                                if($comm->community == "" || $comm->community == " "){
                                    continue;
                                }
                                else{
                                    $newSlug->key = Str::slug($comm->community);
                                }
                            }
                            else{
                                $newSlug->key = Str::slug($comm->subcommunity);
                            }    
                        }
                        else{
                            $newSlug->key = Str::slug($comm->subcommunity);
                        }


                        $newSlug->reference_id = $comm->id;
                        $newSlug->reference_type = 'Botble\RealEstate\Models\DubaiLocations';
                        $newSlug->prefix = 'communities';
                        $newSlug->created_at = Carbon::now();
                        $newSlug->save();
                    }
            }
        }
        if(!$communities3->isEmpty()){
            foreach ($communities3 as $key => $comm) {
                    $checkSlug = Slug::where('reference_id',$comm->id)->where('reference_type','Botble\RealEstate\Models\DubaiLocations')->first();
                    if($checkSlug){
                        continue;
                    }
                    else
                    {
                        $newSlug = new Slug;
                        if($comm->property == "" || $comm->property == " "){
                            if($comm->subcommunity == "" || $comm->subcommunity == " "){
                                if($comm->community == "" || $comm->community == " "){
                                    continue;
                                }
                                else{
                                    $newSlug->key = Str::slug($comm->community);
                                }
                            }
                            else{
                                $newSlug->key = Str::slug($comm->subcommunity);
                            }    
                        }
                        else{
                            $newSlug->key = Str::slug($comm->property);
                        }
                       
                        $newSlug->reference_id = $comm->id;
                        $newSlug->reference_type = 'Botble\RealEstate\Models\DubaiLocations';
                        $newSlug->prefix = 'communities';
                        $newSlug->created_at = Carbon::now();
                        $newSlug->save();
                    }
            }
        }
        $this->error('Done');
        // $this->info("Deactivated $affected user(s).");
    }
}
