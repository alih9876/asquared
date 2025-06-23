<?php

namespace Theme\FlexHome\Http\Controllers;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Blog\Repositories\Interfaces\PostInterface;
use Botble\Career\Models\Career;
use Botble\Career\Repositories\Interfaces\CareerInterface;
use Botble\RealEstate\Repositories\Interfaces\TestimonialInterface;
use Botble\Page\Repositories\Interfaces\PageInterface;
use Botble\RealEstate\Enums\ModerationStatusEnum;
use Botble\RealEstate\Enums\PropertyStatusEnum;
use Botble\RealEstate\Enums\PropertyTypeEnum;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\FavouriteProperty;
use Botble\RealEstate\Models\Agent;
use Botble\RealEstate\Models\Testimonial;
use Botble\RealEstate\Models\Property;
use Botble\Page\Models\Page;
use Botble\Base\Models\MetaBox;
// use Botble\RealEstate\Models\FavouriteProperty;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\PropertyInterface;
use Botble\RealEstate\Repositories\Interfaces\AgentInterface;
use Botble\RealEstate\Repositories\Interfaces\FeatureInterface;
use Botble\RealEstate\Repositories\Interfaces\FavouritePropertyInterface;
use Botble\SeoHelper\SeoOpenGraph;
use Botble\Slug\Repositories\Interfaces\SlugInterface;
use Botble\Theme\Events\RenderingHomePageEvent;
use Botble\Theme\Http\Controllers\PublicController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SeoHelper;
use SlugHelper;
use Theme;
use DB;
use Hash;
use Botble\ACL\Models\User;
use Botble\ACL\Repositories\Interfaces\UserInterface;
use Botble\Vendor\Notifications\API\ConfirmEmailNotification;
use Theme\FlexHome\Http\Resources\PostResource;
use Theme\FlexHome\Http\Resources\PropertyResource;
use Botble\ACL\Services\CreateUserService;
use Carbon\Carbon;
class FlexHomeController extends PublicController
{
    /**
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getIndex(BaseHttpResponse $response)
    {
        $categoryRepository = app(CategoryInterface::class);
        $testimonialRepository = app(TestimonialInterface::class);
        $featureRepository = app(FeatureInterface::class);
        $propertyRepository = app(PropertyInterface::class);
        $postRepository = app(PostInterface::class);
        $categories = $categoryRepository->pluck('re_categories.name', 're_categories.id', 're_categories.p_type');
        $categoriess = DB::table('re_categories')->get();
        $features = $featureRepository->pluck('re_features.name', 're_features.id');
        $posts =
            // print_r($features);ex
            // FeatureInterface $featureRepository
        $homepage = $this->settingStore->get('show_on_front');
        if ($homepage) {
            $homepage = app(PageInterface::class)->findById($homepage);
            if ($homepage) {
                // dd($homepage);exit;
                // echo $homepage->slug;exit;
                // return $this->getView($response, $homepage->slug);
            }
        }
        Theme::breadcrumb()->add(__('Home'), url('/'));

        event(RenderingHomePageEvent::class);

        $areas = array();

        // We need to showw only fillowing categoriees on homepage
        /*
        Apartment = 1,
        Townhouse = 8,
        Penthouse = 9,
        Villa = 31,

        */ 

        $filters = [
            /*'purpose' => 'sale',*/
            'show_home' => 1,
            'completion_status' => 'ready',
            'sort' => 'price-hl',
        ];

        $params = [
            'paginate' => [
                'per_page'      => 4,
                'current_paged' => 1,
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];

        //Apartment
        $filters['category_id'] = 1;

        $aproperties = $propertyRepository->getProperties($filters, $params);
        $apartments = $aproperties['props'];


        $filters['Exclusive'] = 1;
        unset($filters['completion_status']);
        unset($filters['show_home']);
        unset($filters['category_id']);
        $params['paginate']['per_page'] = 5;

        $bproperties = $propertyRepository->getProperties($filters, $params);
        $latest_launches = $bproperties['props'];
        // dd($latest_launches);


        //Townhouse
        $filters['category_id'] = 8;

        $aproperties = $propertyRepository->getProperties($filters, $params);
        $townhouse = $aproperties['props'];

        //Penthouse
        $filters['category_id'] = 9;

        $aproperties = $propertyRepository->getProperties($filters, $params);
        $penthouse = $aproperties['props'];


        //Villa
        $filters['category_id'] = 31;

        $aproperties = $propertyRepository->getProperties($filters, $params);
        $villas = $aproperties['props'];
        // $cats = $aproperties['cats'];


        //Get offplan properties for homepage
        unset($filters['category_id']);
        $filters['completion_status'] = 'off_plan';

        $aproperties = $propertyRepository->getProperties($filters, $params);
        $op_properties = $aproperties['props'];
        // $cats = $aproperties['cats'];
        // var_dump($cats);exit;

        //Get Locations for Home Search Bar Suggestions;
        $locations = DB::table('re_properties')->distinct()->get(['location']);
        $prop_names = DB::table('re_properties')->distinct()->get(['name']);

        $master_locations = array();
        foreach ($locations as $location) {
            $master_locations[] = $location->location;
        }
        foreach ($prop_names as $location) {
            $master_locations[] = $location->name;
        }
        ksort($master_locations);
        // print_r($query->count());exit;

        $locations = DB::table('re_projects')->distinct()->get(['location']);
        $prop_names = DB::table('re_projects')->distinct()->get(['name']);

        $master_projects = array();
        foreach ($locations as $location) {
            $master_projects[] = $location->location;
        }
        foreach ($prop_names as $location) {
            $master_projects[] = $location->name;
        }
        $investors = DB::table('re_investors')->distinct()->get(['name']);
        foreach ($investors as $location) {
            $master_projects[] = $location->name;
        }
        ksort($master_projects);

        // dd($master_projects);

        $projects = collect([]);

        if (is_plugin_active('real-estate')) {
            $projects = app(ProjectInterface::class)->advancedGet([
                'condition' => [
                    're_projects.is_featured' => true,
                ],
                'take'      => 7,
                'with'      => ['currency'],
            ]);
        }
        $posts = $postRepository->advancedGet([
            'condition' => [
                'posts.status' => BaseStatusEnum::PUBLISHED,
            ],
            'take'      => 7,
            'order_by' => ['posts.created_at' => 'DESC'],
        ]);

        $testimonials = $testimonialRepository->advancedGet([
            'take'      => 700,
            'order_by' => ['re_reviews.created_at' => 'DESC'],
        ]);
        //print_r($posts);exit;

        $metas = array('name' => 'keywords', 'content' => 'some,asd, as,d a,sd asd');

        // $mta = new SeoHelper();
        // dd($mta);


        SeoHelper::setDescription(Str::words(theme_option('seo_description'), 120));
        SeoHelper::addMeta('keywords', theme_option('seo_keywords'));

        return Theme::scope('index', compact('features', 'categories', 'categoriess','projects', 'posts', 'testimonials', 'master_locations', 'op_properties', 'apartments', 'townhouse', 'penthouse', 'villas', 'master_projects', 'latest_launches'))->render();
    }


    public  function saveBooking(Request $request)
    {
        //dd($request->all());
        \Validator::make($request->all(), [

            'property_id' => 'required',
            'meeting_time' => 'required',
            'meeting_duration' => 'required',
            'meeting_date' => 'required',
        ]);


        \App\Booking::create([
            'user_id' => auth()->user()->id,
            'property_id' => $request->property_id,
            'meeting_time' => $request->meeting_time,
            'meeting_duration' => $request->duration,
            'meeting_date' => $request->date,

        ]);

        $response['message'] = "Meeting   Request Sent";

        return  response()->json($response);
    }
    public  function saveOffer(Request $request)
    {

        \App\Offer::create([
            'user_id' => auth()->user()->id,
            'property' => $request->property,
            'offer' => $request->offer,
            'payment' => $request->payment,
        ]);

        $response['message'] = "Thank You, Your offer has been sent. Please wait for the response";

        return  response()->json($response);
    }

    public  function register(Request   $request)
    {

        $request->validate([
            'first_name' => 'required|max:120',
            'last_name'  => 'required|max:120',
            'email'      => 'required|email|max:255|unique:users',
            'password'   => 'required|min:6',
        ]);
        //register
        $user = \App\User::create([
            'first_name' => $request->first_name,
            'username' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => 5,
        ]);
        // $user=User::create()->id;

        $token = Hash::make(Str::random(32));

        $token = str_replace("/", "", $token);
        $token = str_replace("\\", "", $token);


        $user->email_verify_token = $token;
        $user->save();

        $user->notify(new ConfirmEmailNotification($token));
        // zzsreurahbskhifs
        //assign-role-to-client
        //        $role=\DB::table('roles')->where('name','client')->first();

        \DB::table('role_users')->insert([
            'user_id' => $user->id,
            'role_id' => 5
        ]);

        //
        $response['success'] = true;
        $response['error'] = false;
        $response['message'] = "Account created Successfully! Please check your email to confirm your registration";

        return  response()->json($response);
    }
    protected function sendConfirmationToUser($vendor)
    {
        // Notify the user
        $notificationConfig = config('plugins.vendor.general.notification');
        if ($notificationConfig) {
            $notification = app($notificationConfig);
            $vendor->notify($notification);
        }
    }

    public function login(Request $request)
    {
        $request->validate(['email' => 'required', 'password' => 'required']);

        $user = app(UserInterface::class)->getFirstBy(['email' => $request->email]);

        if (!$user) {
            $response['success'] = false;
            $response['error'] = true;
            $response['message'] = 'Wrong email provided.';
        } elseif (empty($user->confirmed_at)) {
            $response['success'] = false;
            $response['error'] = true;
            $response['message'] = 'Please activate your account first.';
            $response['activate'] = true;
        } else {
            $user = ['email' => $request->email, 'password' => $request->password];
            $login = \Auth::attempt($user);
            if ($login) {
                $response['success'] = true;
                $response['error'] = false;
                $response['message'] = "Login Success!";
            } else {
                $response['success'] = false;
                $response['error'] = true;
                $response['message'] = 'Incorrect password';
            }
        }


        return  response()->json($response);
    }


    public function logout()
    {

        \Auth::logout();
        return  redirect('/');
    }


    public function fetchDetails(Request $request)
    {
        $property = Property::find($request->prop_id);
        //        dd($property);
        return response()->json($property);
    }


    public  function    markFav(Request $request)
    {
        //dd($request->all());

        //$rules=['id'=>'required'];

        //$this->validate($request,$rules);
        $fRepository = app(FavouritePropertyInterface::class);
        $pfav = FavouriteProperty::where('user_id', auth()->user()->id)->where('property_id', $request->id)->first();
        if (!empty($pfav)) {
            $pfav->delete();
            $response['message'] = 'Property removed from favourites';
            $response['state'] = 0;
        } else {
            $favourites = $fRepository->getModel();
            $favourites->user_id = auth()->user()->id;
            $favourites->property_id = $request->id;
            $fRepository->createOrUpdate($favourites);
            $response['message'] = 'Property added to your favourites';
            $response['state'] = 1;
        }


        $response['success'] = true;
        $response['error'] = false;


        return response()->json($response);
    }


    public  function    removeFav(Request $request)
    {
        //dd($request->all());

        //$rules=['id'=>'required'];

        //$this->validate($request,$rules);

        $fav=FavouriteProperty::where(
            ['user_id',auth()->user()->id],
            ['property_id',$request->id])->first();

        if ($fav) {
            $fav->delete();
        }

        $response['success'] = true;
        $response['error'] = false;
        $response['message'] = 'Property removed to your favourite properties';

        return response()->json($response);
    }

    /**
     * @param BaseHttpResponse $response
     * @param null $key
     * @return BaseHttpResponse|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getView(BaseHttpResponse $response, $key = null)
    {
        return parent::getView($response, $key);
    }

    /**
     * @return mixed
     */
    public function getSiteMap()
    {
        return parent::getSiteMap();
    }

    private function get_keywords($model, $id){
        $seo = MetaBox::where('reference_type', $model)->where('reference_id', $id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    return $mv['seo_tags'];
                return '';
            }
        }
    }

    /**
     * @param string $key
     * @param SlugInterface $slugRepository
     * @param ProjectInterface $projectRepository
     * @return \Illuminate\Http\Response|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getProject(string $key, SlugInterface $slugRepository, ProjectInterface $projectRepository)
    {
        $slug = $slugRepository->getFirstBy(['slugs.key' => $key, 'prefix' => SlugHelper::getPrefix(Project::class)]);

        if (!$slug) {
            abort(404);
        }

        $project = $projectRepository->getFirstBy([
            'id' => $slug->reference_id,
        ], ['*'], ['features', 'currency', 'category']);

        if (!$project) {
            abort(404);
        }

        SeoHelper::setTitle($project->name)->setDescription(Str::words($project->description, 120));
        SeoHelper::addMeta('keywords', $this->get_keywords('Botble\RealEstate\Models\Project', $project->id));

        $meta = new SeoOpenGraph;
        if ($project->image) {
            $meta->setImage(get_image_url($project->banner));
        }
        $meta->setDescription($project->description);
        $meta->setUrl(route('public.project', $slug->key));
        $meta->setTitle($project->name);
        $meta->setType('article');

        SeoHelper::setSeoOpenGraph($meta);

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add($project->name, route('public.project', $slug));

        $relatedProjects = $projectRepository->getRelatedProjects(
            $project->id,
            4
        );

        Theme::asset()->usePath()->add(
            'validation-jquery-css',
            'libraries/jquery-validation/validationEngine.jquery.css'
        );
        Theme::asset()->add(
            'images-grid-css',
            'https://cdn.jsdelivr.net/gh/taras-d/images-grid/src/images-grid.min.css'
        );
        Theme::asset()->container('header')->add(
            'images-grid-js',
            'https://cdn.jsdelivr.net/gh/taras-d/images-grid/src/images-grid.min.js',
            ['jquery']
        );
        Theme::asset()->container('header')->usePath()->add(
            'jquery-validationEngine-vi-js',
            'libraries/jquery-validation/jquery.validationEngine-vi.js',
            ['jquery']
        );
        Theme::asset()->container('header')->usePath()->add(
            'jquery-validationEngine-js',
            'libraries/jquery-validation/jquery.validationEngine.js',
            ['jquery']
        );

        do_action(BASE_ACTION_PUBLIC_RENDER_SINGLE, PROJECT_MODULE_SCREEN_NAME, $project);

        $images = [];
        foreach ($project->images as $image) {
            $images[] = get_object_image($image);
        }

        return Theme::scope('project', compact('project', 'images', 'relatedProjects'))->render();
    }

    /**
     * @param string $key
     * @param SlugInterface $slugRepository
     * @param PropertyInterface $propertyRepository
     * @return \Illuminate\Http\Response|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getTeam(Request $request, string $key, SlugInterface $slugRepository, AgentInterface $agentRepository)
    {

        /*$slug = $slugRepository->getFirstBy(['slugs.key' => $key, 'prefix' => SlugHelper::getPrefix(Agent::class)]);

        if (!$slug) {
            abort(404);
        }*/



        $agent = $agentRepository->getAgent($key);

        if (!$agent) {
            abort(404);
        }

        SeoHelper::setTitle($agent->name)->setDescription(Str::words($agent->about_me, 120));
        SeoHelper::addMeta('keywords', $this->get_keywords('Botble\RealEstate\Models\Agent', $agent->id));
        $meta = new SeoOpenGraph;
        if ($agent->image) {
            $meta->setImage(get_image_url($agent->image));
        }
        $meta->setDescription($agent->description);
        $meta->setUrl(route('public.single_agent', $key));
        $meta->setTitle($agent->name);
        $meta->setType('article');

        SeoHelper::setSeoOpenGraph($meta);

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add($agent->name, route('public.single_agent', $key));

        Theme::asset()->usePath()->add(
            'validation-jquery-css',
            'libraries/jquery-validation/validationEngine.jquery.css'
        );
        Theme::asset()->add(
            'images-grid-css',
            'https://cdn.jsdelivr.net/gh/taras-d/images-grid/src/images-grid.min.css'
        );
        Theme::asset()->container('header')->add(
            'images-grid-js',
            'https://cdn.jsdelivr.net/gh/taras-d/images-grid/src/images-grid.min.js',
            ['jquery']
        );
        Theme::asset()->container('header')->usePath()->add(
            'jquery-validationEngine-vi-js',
            'libraries/jquery-validation/jquery.validationEngine-vi.js',
            ['jquery']
        );
        Theme::asset()->container('header')->usePath()->add(
            'jquery-validationEngine-js',
            'libraries/jquery-validation/jquery.validationEngine.js',
            ['jquery']
        );

        // dd($key) ;exit;
        $filters = [
            'agent_id' => $key,
            'purpose'     => null,
        ];

        $params = [
            'paginate' => [
                'per_page'      => 4,
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];
        $propertyRepository = app(PropertyInterface::class);

        $properties = $propertyRepository->getProperties($filters, $params);
        $properties = $properties['props'];
        // print_r($properties);exit;

        return Theme::scope('single_agent', compact('agent', 'properties'))->render();
    }

    /**
     * @param string $key
     * @param SlugInterface $slugRepository
     * @param PropertyInterface $propertyRepository
     * @return \Illuminate\Http\Response|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function getProperty(string $key, SlugInterface $slugRepository, PropertyInterface $propertyRepository, CategoryInterface $categoryRepository)
    {
        //dd("heheh");
        $slug = $slugRepository->getFirstBy(['slugs.key' => $key, 'prefix' => SlugHelper::getPrefix(Property::class)]);

        if (!$slug) {
            abort(404);
        }

        $property = $propertyRepository->getProperty($slug->reference_id, ['features', 'project', 'currency', 'author', 'category']);
        if (!$property) {
            abort(404);
        }

        SeoHelper::setTitle($property->name)->setDescription(Str::words($property->description, 120));
        SeoHelper::addMeta('keywords', $this->get_keywords('Botble\RealEstate\Models\Property', $property->id));

        $meta = new SeoOpenGraph;
        if ($property->image) {
            $meta->setImage(get_image_url($property->image));
        }
        $meta->setDescription($property->description);
        $meta->setUrl(route('public.property', $slug->key));
        $meta->setTitle($property->name);
        $meta->setType('article');

        SeoHelper::setSeoOpenGraph($meta);

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add($property->name, route('public.property', $slug));

        Theme::asset()->usePath()->add(
            'validation-jquery-css',
            'libraries/jquery-validation/validationEngine.jquery.css'
        );
        Theme::asset()->add(
            'images-grid-css',
            'https://cdn.jsdelivr.net/gh/taras-d/images-grid/src/images-grid.min.css'
        );
        Theme::asset()->container('header')->add(
            'images-grid-js',
            'https://cdn.jsdelivr.net/gh/taras-d/images-grid/src/images-grid.min.js',
            ['jquery']
        );
        Theme::asset()->container('header')->usePath()->add(
            'jquery-validationEngine-vi-js',
            'libraries/jquery-validation/jquery.validationEngine-vi.js',
            ['jquery']
        );
        Theme::asset()->container('header')->usePath()->add(
            'jquery-validationEngine-js',
            'libraries/jquery-validation/jquery.validationEngine.js',
            ['jquery']
        );

        do_action(BASE_ACTION_PUBLIC_RENDER_SINGLE, PROPERTY_MODULE_SCREEN_NAME, $property);

        $related_properties = $propertyRepository->getRelatedProperties($property->id, 4);


        $images = [];
        foreach ($property->images as $image) {
            $images[] = get_object_image($image);
        }
        $categories = $categoryRepository->pluck('re_categories.name', 're_categories.id');
        $featureRepository = app(FeatureInterface::class);
        $locations = DB::table('re_properties')->distinct()->get(['location']);
        $prop_names = DB::table('re_properties')->distinct()->get(['name']);

        $master_locations = array();
        foreach ($locations as $location) {
            $master_locations[] = $location->location;
        }
        foreach ($prop_names as $location) {
            $master_locations[] = $location->name;
        }
        ksort($master_locations);

        $features = $featureRepository->pluck('re_features.name', 're_features.id');
        $categoriess = DB::table('re_categories')->get();
        // echo $property->completion_status;exit;
        if ($property->completion_status == 'off-plan' || $property->completion_status == 'off_plan') {
            return Theme::scope('property', compact('property', 'images', 'related_properties', 'categories', 'categoriess', 'features', 'master_locations'))->render();
        }
        $property->favourite = false;
        if (auth()->user() != null) {
            $pfav = FavouriteProperty::where('user_id', auth()->user()->id)->where('property_id', $property->id)->first();
            if (!empty($pfav)) {
                $property->favourite = true;
            } else {
                $property->favourite = false;
            }
        }

        return Theme::scope('property-regular', compact('property', 'images', 'related_properties', 'categories', 'categoriess', 'features', 'master_locations'))->render();
    }

    public function get_projects(Request $reques){
        // echo 'Hello';
    }

    /**
     * @param Request $request
     * @param ProjectInterface $projectRepository
     * @param CategoryInterface $categoryRepository
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse|\Response
     */
    public function getProjects(
        Request $request,
        ProjectInterface $projectRepository,
        CategoryInterface $categoryRepository,
        BaseHttpResponse $response
    ) {
        // echo 'hello';exit
        SeoHelper::setTitle(__('Projects'));

        $filters = [
            'keyword'     => $request->input('k'),
            'property_type'      => $request->input('property_type'),
            'location' => (is_array($request->input('location')) ? $request->input('location', []) : $request->input('location')),
            'bedrooms'   => $request->input('bedrooms'),
            'posession'   => $request->input('posession'),
            'min_price'    => $request->input('min_price'),
            'max_price'    => $request->input('max_price'),
            'min_bed' => $request->input('min_bed'),
            'sort_by' => $request->input('sort_by'),
        ];

        $params = [
            'paginate' => [
                'per_page'      => theme_option('number_of_projects_per_page', 120),
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => [
                're_projects.created_at' => 'DESC',
                're_projects.is_featured' => 'DESC',
            ],
        ];



        $projects = $projectRepository->getProjects($filters, $params);

        Theme::breadcrumb()
        ->add(__('New Projects'), url('/'))
        ->add(__('UAE'), url('/'))
        ->add(__('Dubai'), route('public.projects'));

        if ($request->ajax()) {
            return $response->setData(Theme::partial('search-suggestion', ['items' => $projects]));
        }

        $categories = $categoryRepository->pluck('re_categories.name', 're_categories.id');
        $locations = DB::table('re_projects')->distinct()->get(['location']);
        $prop_names = DB::table('re_projects')->distinct()->get(['name']);
        $investors = DB::table('re_investors')->distinct()->get(['name']);

        $master_projects = array();
        foreach ($locations as $location) {
            $master_projects[] = $location->location;
        }
        foreach ($prop_names as $location) {
            $master_projects[] = $location->name;
        }
        foreach ($investors as $location) {
            $master_projects[] = $location->name;
        }
        ksort($master_projects);
        $featureRepository = app(FeatureInterface::class);
        $features = $featureRepository->pluck('re_features.name', 're_features.id');
        $categoriess = DB::table('re_categories')->get();
        // dd($categories);
        SeoHelper::addMeta('keywords', theme_option('projects_page_keywords'));

        return Theme::scope('projects', compact('projects', 'categories', 'categoriess', 'master_projects', 'features'))->render();
    }

    /**
     * @param Request $request
     * @param PropertyInterface $propertyRepository
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse|\Response
     */
    public function getPropertiesFeed(
        Request $request,
        PropertyInterface $propertyRepository,
        CategoryInterface $categoryRepository,
        BaseHttpResponse $response
    ) {
        SeoHelper::setTitle(__('Properties'));
        
        $filters = [
            'keyword'     => $request->input('k'),
            'type'     => $request->input('type'),
            'purpose'     => $request->input('purpose'),
            'property_type'     => $request->input('property_type'),
            'rent_cycle'     => $request->input('rent_cycle'),
            'rent_cycle'     => $request->input('rent_cycle'),
            'bedroom'     => $request->input('bedroom'),
            'bathroom'    => $request->input('bathroom'),
            'floor'       => $request->input('floor'),
            'min_price'   => $request->input('min_price'),
            'max_price'   => $request->input('max_price'),
            'min_area'   => $request->input('min_area'),
            'max_area'   => $request->input('max_area'),
            'min_bed'   => $request->input('min_bed'),
            'max_bed'   => $request->input('max_bed'),
            'project'     => $request->input('project'),
            'sort'     => $request->input('sort'),
            'category_id' => $request->input('category_id'),
            'city'        => $request->input('city'),
        ];

        $params = [
            'paginate' => [
                /*'per_page'      => theme_option('number_of_properties_per_page', 12),*/
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => ['re_properties.price' => 'ASC'],
        ];

        /*$properties = $propertyRepository->getProperties($filters, $params, false);
        $result_cats = $properties['cats'];
        $properties = $properties['props'];*/
        $properties = Property::where('xml_feed', 1)->where('moderation_status', 'approved')->get();
        $dt = Carbon::now();
        // Property Finder XML Generate
        $xmlns = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
        // $xml = new \SimpleXMLElement($xmlns."\n".);
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?>'
            . '<list last_update="' . $dt->toDateTimeString() . '" listing_count="' . $properties->count() . '"></list>');
        $Listings = array();
        foreach ($properties as $property) {
            // if($property->moderation_status == 'pending')
            // continue;
            $Listing = $xml->addChild('property');

            $Listing->addAttribute('last_update', Carbon::parse($property->updated_at)->toDateTimeString());

            // $Listing->addChild('name', $property->name);
            // $Listing->addChild('title', $property->title);
            // $Listing->addChild('reference_number', $property->id);
            $Listing->addChild('reference_number', $property->Property_Ref_No);
            $Listing->addChild('permit_number', $property->permit_number);
             if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
                $offering_type = 'RR';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
                $offering_type = 'CR';
            elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
                $offering_type = 'RS';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
                $offering_type = 'CS';
            else
                $offering_type = 'RS';
            /*if($property->category->name == 'Land' && $property->purpose == 'Sale'){
                $offering_type = 'LS';
            }*/
            if (empty($offering_type))
                continue;
            $Listing->addChild('offering_type', $offering_type);
            $Listing->addChild('property_type', $property->category->short_code);
            if ($property->price_on_application == 1)
                $Listing->addChild('price_on_application', 'yes');
            else if ($property->price_on_application == 0 || empty($property->price_on_application))
                $Listing->addChild('price_on_application', 'no');
            $Listing->addChild('price', $property->price);
            $Listing->addChild('serice_charge', $property->service_charges);
            $Listing->addChild('cheques', $property->Cheques);
            if ($property->dubaiLocation){
                $Listing->addChild('city', $property->dubaiLocation->city);
            }
            else{
                $Listing->addChild('city', $property->city->name);
            }

            if ($property->dubaiLocation){
                $Listing->addChild('community', $property->dubaiLocation->community);
            }
            else{
                $Listing->addChild('community', $property->Community);
            }
           

            if ($property->dubaiLocation){
                $Listing->addChild('sub_community', htmlspecialchars($property->dubaiLocation->subcommunity));
            }
            else{
                $Listing->addChild('sub_community', htmlspecialchars($property->subcommunity));
            }
            $Listing->addChild('property_name', htmlspecialchars($property->name));
            $Listing->addChild('title_en', htmlspecialchars($property->title));
            $content = $Listing->addChild('description_en');

            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $description = str_replace("<br />
                    &bull;", "&bull;", $property->description);
                // $description = str_replace("<br />", "", $property->description);
                $dess = $child_owner->createCDATASection($description);
                // dd($dess);

                $child_node->appendChild($dess);
            }
            $amenities = array();
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $amenities[] = $feature->short_code;
            }
            if (!empty($amenities)) {
                $amenities = implode(",", $amenities);
                $Listing->addChild('private_amenities', $amenities);
            }
            $Listing->addChild('plot_size', $property->square);
            $Listing->addChild('size', $property->square);
            if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
                $Listing->addChild('bedroom', 'studio');
            else
                $Listing->addChild('bedroom', $property->number_bedroom);

            $Listing->addChild('bathroom', $property->number_bathroom);
            $agent = $Listing->addChild('agent');
            if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
                $agent_profile = Agent::where('id', 10)->first();
                if (!empty($agent_profile)) {
                    $agent->addChild('id', $agent_profile->id);
                    $agent->addChild('name', $agent_profile->name);
                    $agent->addChild('phone', $agent_profile->phone);
                    $agent->addChild('email', $agent_profile->email);
                    $agent->addChild('license_no', $agent_profile->rera_permit);
                        // $agent->addChild('info', $property->agent->title);
                    $agent->addChild('photo', get_object_image($agent_profile->profile_image));
                }
            } else if (!empty($property->agent->rera_permit)) {
                $agent->addChild('id', $property->agent->id);
                $agent->addChild('name', $property->agent->name);
                $agent->addChild('phone', $property->agent->phone);
                $agent->addChild('email', $property->agent->email);
                $agent->addChild('license_no', $agent->rera_permit);
                $agent->addChild('photo', get_object_image($property->agent->profile_image));
            } else {
                $agent_profile = Agent::where('id', 3)->first();
                if (!empty($agent_profile)) {
                    $agent->addChild('id', $agent_profile->id);
                    $agent->addChild('name', $agent_profile->name);
                    $agent->addChild('phone', $agent_profile->phone);
                    $agent->addChild('email', $agent_profile->email);
                    $agent->addChild('license_no', $agent_profile->rera_permit);
                        // $agent->addChild('info', $property->agent->title);
                    $agent->addChild('photo', get_object_image($agent_profile->profile_image));
                }
            }
        $Listing->addChild('floor', $property->number_floor);
        $Listing->addChild('parking', $property->Parking);
        $Listing->addChild('furnished', 'No');
        $images = $Listing->addChild('photo');
        if (!empty($property->images)) {
             foreach ($property->images as $image) {
                 $img = $images->addChild('url', get_object_image($image));
                 $img->addAttribute("last_updated", Carbon::parse($property->updated_at)->toDateTimeString());
                //  $img->addAttribute('watermark', 'yes');
             }
        }
        $floorPlans = $Listing->addChild('floor_plan');
        if (!empty($property->floor_plans)) {
             foreach ($property->floor_plans as $floor_plan) {
                 $floorPlan = $floorPlans->addChild('url', get_object_image($floor_plan));
                 $floorPlan->addAttribute("last_updated", Carbon::parse($property->updated_at)->toDateTimeString());
                //  $img->addAttribute('watermark', 'yes');
             }
        }
        $Listing->addChild('geopoints', $property->long . ',' . $property->lat);
        
        if ($property->investor){
                $Listing->addChild('developer', $property->investor->name);
        }

            if (empty($property->completion_status))
                $Listing->addChild('completion_status', 'completed');
            else if ($property->completion_status == 'completed_property')
                $Listing->addChild('completion_status', 'completed');

            else if ($property->completion_status == 'off_plan' || $property->completion_status == 'off-plan')
                $Listing->addChild('completion_status', 'off_plan');

        }
        // $xml->asXML('php://output');

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/pf_feed.xml');
        echo "Property Finder XML Generated Successfully\n";
        // exit;
        $properties = Property::where('bayut_feed', 1)->where('moderation_status', 'approved')->get();
        $xml = new \SimpleXMLElement('<Properties />');
        $Listings = array();
        foreach ($properties as $property) {
            $Listing = $xml->addChild('Property');
            if (empty($property->Property_Ref_No))
                continue;
            $Listing->addChild('Property_Ref_No', $property->Property_Ref_No);
            if (empty($property->permit_number))
                continue;
            $Listing->addChild('Permit_Number', $property->permit_number);
            if($property->is_deleted){
                $Listing->addChild('Property_Status', 'deleted');
            }
            else{
                $Listing->addChild('Property_Status', 'live');
            }
            if($property->purpose == 'Sale'){
                $Listing->addChild('Property_purpose', 'Buy');
            }
            else{
                $Listing->addChild('Property_purpose', 'Rent');
            }

            if (empty($property->category))
                continue;
            $Listing->addChild('Property_Type', $property->category->short_code);
              
            if(empty($property->square)){
                continue;
            }
         
            $Listing->addChild('Property_Size', $property->square);
            $Listing->addChild('Property_Size_Unit', 'SQFT');
            $Listing->addChild('plotArea', $property->square);
            $Listing->addChild('Furnished', 'No');
            if(empty($property->number_bedroom)){
                continue;
            }
            if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
                $Listing->addChild('Bedrooms', 'studio');
            else
                $Listing->addChild('Bedrooms', $property->number_bedroom);

            $Listing->addChild('Bathrooms', $property->number_bathroom);
              $amenities = array();
            $feature = $Listing->addChild('Features');
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $feature->addChild('Feature', $feature->name);
            }
         
            if($property->completion_status == 'off_plan' || $property->completion_status == 'Offplan'){
                $Listing->addChild('Off_plan', 'yes');
                $Listing->addChild('offplanDetails_saleType', 'New');  //New     OR   // Resale
                $Listing->addChild('offplanDetails_dldWaiver', $property->dld_waiver);
                // $Listing->addChild('offplanDetails_originalPrice', $property->price_from);  //Only For Resale
                // $Listing->addChild('offplanDetails_amountPaid', $property->price_from);  //Only For Resale
            }
            else{
                $Listing->addChild('Off_plan', 'no');
            }

            $portal = $Listing->addChild('Portals');
            $portal->addChild('Portal', 'Bayut');
            $portal->addChild('Portal', 'Dubizzle');
            $Listing->addChild('Last_Updated', Carbon::parse($property->updated_at)->toDateTimeString());
            $Listing->addChild('Property_Title', htmlspecialchars($property->name));
            if(empty($property->content)){
                continue;
            }
            $content = $Listing->addChild('Property_Description');
            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $description = str_replace("<br />
                    &bull;", "&bull;", $property->content);
                // $description = str_replace("<br />", "", $property->description);
                $dess = $child_owner->createCDATASection($description);
                // dd($dess);
                $child_node->appendChild($dess);
            }

            $Listing->addChild('Price', $property->price);
            

            $images = $Listing->addChild('Images');
            if (!empty($property->images)) {
                foreach ($property->images as $image) {
                    $img = $images->addChild('Image', get_object_image($image));
                }
            }
           

            if ($property->dubaiLocation){
                $Listing->addChild('City', $property->dubaiLocation->city);
            }
            else{
                $Listing->addChild('City', $property->city->name);
            }

            if ($property->dubaiLocation){
                $Listing->addChild('Locality', $property->dubaiLocation->community);
            }
            else{
                $Listing->addChild('Locality', $property->Community);
            }
           

            try{
                if ($property->dubaiLocation){
                    $Listing->addChild('Sub_Locality', htmlspecialchars($property->dubaiLocation->subcommunity));
                }
                else{
                    $Listing->addChild('Sub_Locality', htmlspecialchars($property->subcommunity));
                }
            
            }catch(Exception $e){
                echo 'experience';exit;
            }
            if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
                $agent_profile = Agent::where('id', 10)->first();
                if (!empty($agent_profile)) {
                    $Listing->addChild('Listing_Agent', $agent_profile->name);
                    $Listing->addChild('Listing_Agent_Phone', $agent_profile->phone);
                    $Listing->addChild('Listing_Agent_Email', $agent_profile->email);
                }
            } 
            else if (!empty($property->agent->rera_permit)) {
                    $Listing->addChild('Listing_Agent', $property->agent->name);
                    $Listing->addChild('Listing_Agent_Phone', $property->agent->phone);
                    $Listing->addChild('Listing_Agent_Email', $property->agent->email);
            } else {
                $agent_profile = Agent::where('id', 3)->first();
                if (!empty($agent_profile)) {
                    $Listing->addChild('Listing_Agent', $agent_profile->name);
                    $Listing->addChild('Listing_Agent_Phone', $agent_profile->phone);
                    $Listing->addChild('Listing_Agent_Email', $agent_profile->email);
                }
            }


        }



        $xml = new \SimpleXMLElement('<List last_update="' . $dt->toDateTimeString() . '" listing_count="' . $properties->count() . '"/>');
        $Listings = array();
    foreach ($properties as $property) {
            if ($property->bayut_feed == 0)
                continue;
            $Listing = $xml->addChild('property');

            $Listing->addAttribute('last_update', Carbon::parse($property->updated_at)->toDateTimeString());

            $Listing->addChild('name', htmlspecialchars($property->name));
            // $Listing->addChild('title', $property->title);

            // $Listing->addChild('reference_number', $property->id);
            if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
                $offering_type = 'RR';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
                $offering_type = 'CR';
            elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
                $offering_type = 'RS';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
                $offering_type = 'CS';
            if ($property->category->name == 'Land' && $property->purpose == 'Sale') {
                $offering_type = 'LS';
            }
            if (empty($offering_type))
                continue;
            $Listing->addChild('offering_type', $offering_type);
            $Listing->addChild('property_type', $property->category->short_code);
            /*$Listing->addChild('Unit_Model', $property->Unit_Model);
            $Listing->addChild('Primary_View', $property->Primary_View);*/
            // $Listing->addChild('Unit_Builtup_Area', $property->Unit_Builtup_Area);
            // $Listing->addChild('Property_Title', $property->Property_Title);
            $content = $Listing->addChild('description_en');

            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $child_node->appendChild($child_owner->createCDATASection($property->description));
            }
            $Listing->addChild('city', $property->city->name);
            $Listing->addChild('community', $property->Community);
            $Listing->addChild('sub_community', htmlspecialchars($property->subcommunity));
            /*$Listing->addChild('Exclusive', $property->Exclusive);
           */
            $Listing->addChild('cheques', $property->Cheques);
            $Listing->addChild('plot_size', $property->square);
            $Listing->addChild('longitude', $property->long);
            $Listing->addChild('latitude', $property->lat);
            $Listing->addChild('size', $property->square);
            $Listing->addChild('property_name', $property->Property_Name);
            $Listing->addChild('title_en', htmlspecialchars($property->title));

            /*$Listing->addChild('Property_Ref_No', $property->Property_Ref_No);
           $Listing->addChild('Last_Updated', $property->updated_at);
           $Listing->addChild('Listing_Date', $property->created_at);*/

           if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
            $Listing->addChild('bedroom', 'studio');
        else
            $Listing->addChild('bedroom', $property->number_bedroom);

        $Listing->addChild('bathroom', $property->number_bathroom);

        $agent = $Listing->addChild('agent');
        if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
            $agent_profile = Agent::where('id', 10)->first();
            if (!empty($agent_profile)) {
                $agent->addChild('id', $agent_profile->id);
                $agent->addChild('name', $agent_profile->name);
                $agent->addChild('phone', $agent_profile->phone);
                $agent->addChild('email', $agent_profile->email);
                $agent->addChild('license_no', $agent_profile->rera_permit);
                    // $agent->addChild('info', $property->agent->title);
                $agent->addChild('photo', get_object_image($agent_profile->profile_image));
            }
        } else if (!empty($property->agent->rera_permit)) {
            $agent->addChild('id', $property->agent->id);
            $agent->addChild('name', $property->agent->name);
            $agent->addChild('phone', $property->agent->phone);
            $agent->addChild('email', $property->agent->email);
            $agent->addChild('license_no', $agent->rera_permit);
            $agent->addChild('photo', get_object_image($property->agent->profile_image));
        } else {
            $agent_profile = Agent::where('id', 3)->first();
            if (!empty($agent_profile)) {
                $agent->addChild('id', $agent_profile->id);
                $agent->addChild('name', $agent_profile->name);
                $agent->addChild('phone', $agent_profile->phone);
                $agent->addChild('email', $agent_profile->email);
                $agent->addChild('license_no', $agent_profile->rera_permit);
                    // $agent->addChild('info', $property->agent->title);
                $agent->addChild('photo', get_object_image($agent_profile->profile_image));
            }
        }
        $Listing->addChild('price', $property->price);
            // $Listing->addChild('Frequency', $property->Frequency);
        $Listing->addChild('reference_number', $property->Property_Ref_No);
        /*$Listing->addChild('No_of_Rooms', $property->No_of_Rooms);*/
        $Listing->addChild('geopoints', $property->long . ',' . $property->lat);
            /*$Listing->addChild('unit_measure', 'Sq.Ft.');
            $Listing->addChild('Featured', $property->Featured);*/

            $images = $Listing->addChild('photo');
            if (!empty($property->images)) {
                foreach ($property->images as $image) {
                    $img = $images->addChild('url', get_object_image($image));
                    $img->addAttribute("last_updated", Carbon::parse($property->updated_at)->toDateTimeString());
                    $img->addAttribute('watermark', 'yes');
                }
            }

            // $features = $Listing->addChild('private_amenities');
            $amenities = array();
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $amenities[] = $feature->short_code;
            }
            if (!empty($amenities)) {
                $amenities = implode(",", $amenities);
                $Listing->addChild('private_amenities', $amenities);
            }

            /*$Listing->addChild('company_name', $property->company_name);
            $Listing->addChild('company_logo', $property->developer_logo);*/
            $Listing->addChild('parking', $property->Parking);
            $Listing->addChild('price_on_application', $property->price_on_application);
            /*$Listing->addChild('off_plan', $property->off_plan);*/
            $Listing->addChild('permit_number', $property->permit_number);
            $Listing->addChild('floor', $property->number_floor);
            if (empty($property->completion_status))
                $Listing->addChild('completion_status', 'completed');


            $Listing->addChild('completion_status', str_replace("-", "_", $property->completion_status));
    }
        // $xml->asXML('php://output');

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/bayut_feed.xml');
        echo "Byut XML Generated Successfully\n";

        $properties = Property::where('generic_feed', 1)->where('moderation_status', 'approved')->get();
        $xml = new \SimpleXMLElement('<List last_update="' . $dt->toDateTimeString() . '" listing_count="' . $properties->count() . '"/>');
        $Listings = array();
        foreach ($properties as $property) {
            if ($property->generic_feed == 0)
                continue;
            $Listing = $xml->addChild('property');

            $Listing->addAttribute('last_update', Carbon::parse($property->updated_at)->toDateTimeString());

            $Listing->addChild('name', htmlspecialchars($property->name));
            // $Listing->addChild('title', $property->title);
            $offering_type = '';
            // $Listing->addChild('reference_number', $property->id);
            if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
                $offering_type = 'RR';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
                $offering_type = 'CR';
            elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
                $offering_type = 'RS';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
                $offering_type = 'CS';
            if ($property->category->name == 'Land' && $property->purpose == 'Sale') {
                $offering_type = 'LS';
            }
            // if(empty($offering_type))
            // continue;
            $Listing->addChild('offering_type', $offering_type);
            $Listing->addChild('property_type', $property->category->short_code);
            /*$Listing->addChild('Unit_Model', $property->Unit_Model);
            $Listing->addChild('Primary_View', $property->Primary_View);*/
            // $Listing->addChild('Unit_Builtup_Area', $property->Unit_Builtup_Area);
            // $Listing->addChild('Property_Title', $property->Property_Title);
            $content = $Listing->addChild('description_en');

            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $child_node->appendChild($child_owner->createCDATASection($property->description));
            }
            $Listing->addChild('city', $property->city->name);
            $Listing->addChild('community', $property->Community);
            $Listing->addChild('sub_community', htmlspecialchars($property->subcommunity));
            /*$Listing->addChild('Exclusive', $property->Exclusive);
           */
            $Listing->addChild('cheques', $property->Cheques);
            $Listing->addChild('plot_size', $property->square);
            $Listing->addChild('longitude', $property->long);
            $Listing->addChild('latitude', $property->lat);
            $Listing->addChild('size', $property->square);
            $Listing->addChild('property_name', $property->Property_Name);
            $Listing->addChild('title_en', htmlspecialchars($property->title));

            /*$Listing->addChild('Property_Ref_No', $property->Property_Ref_No);
           $Listing->addChild('Last_Updated', $property->updated_at);
           $Listing->addChild('Listing_Date', $property->created_at);*/

           if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
            $Listing->addChild('bedroom', 'studio');
        else
            $Listing->addChild('bedroom', $property->number_bedroom);

        $Listing->addChild('bathroom', $property->number_bathroom);

        $agent = $Listing->addChild('agent');
        $agent->addChild('id', $property->agent->id);
        $agent->addChild('name', $property->agent->name);
        $agent->addChild('phone', $property->agent->phone);
        $agent->addChild('email', $property->agent->email);
        $agent->addChild('info', $property->agent->title);
        $agent->addChild('photo', get_object_image($property->agent->profile_image));
        $Listing->addChild('price', $property->price);
            // $Listing->addChild('Frequency', $property->Frequency);
        $Listing->addChild('reference_number', $property->Property_Ref_No);
        /*$Listing->addChild('No_of_Rooms', $property->No_of_Rooms);*/
        $Listing->addChild('geopoints', $property->long . ',' . $property->lat);
            /*$Listing->addChild('unit_measure', 'Sq.Ft.');
            $Listing->addChild('Featured', $property->Featured);*/

            $images = $Listing->addChild('photo');
            if (!empty($property->images)) {
                foreach ($property->images as $image) {
                    $img = $images->addChild('url', get_object_image($image));
                    $img->addAttribute("last_updated", Carbon::parse($property->updated_at)->toDateTimeString());
                    $img->addAttribute('watermark', 'yes');
                }
            }

            // $features = $Listing->addChild('private_amenities');
            $amenities = array();
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $amenities[] = $feature->short_code;
            }
            if (!empty($amenities)) {
                $amenities = implode(",", $amenities);
                $Listing->addChild('private_amenities', $amenities);
            }

            /*$Listing->addChild('company_name', $property->company_name);
            $Listing->addChild('company_logo', $property->developer_logo);*/
            $Listing->addChild('parking', $property->Parking);
            $Listing->addChild('price_on_application', $property->price_on_application);
            /*$Listing->addChild('off_plan', $property->off_plan);*/
            $Listing->addChild('permit_number', $property->permit_number);
            $Listing->addChild('floor', $property->number_floor);
            if (empty($property->completion_status))
                $Listing->addChild('completion_status', 'completed');


            $Listing->addChild('completion_status', str_replace("-", "_", $property->completion_status));
        }
        // $xml->asXML('php://output');

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/sfre_feed.xml');
        echo "Springfield XML Generated Successfully";


        $properties = Property::where('dubizzle_feed', 1)->where('moderation_status', 'approved')->get();
        $xml = new \SimpleXMLElement('<dubizzlepropertyfeed/>');
        $Listings = array();
        foreach ($properties as $property) {
            if ($property->dubizzle_feed == 0)
                continue;
            $Listing = $xml->addChild('property');

            /*$Listing->addAttribute('last_update', Carbon::parse($property->updated_at)->toDateTimeString());*/

            $Listing->addChild('status', $property->moderation_status == 'pending' ? 'deleted' : 'vacant');


            // $Listing->addChild('name', $property->name);
            // $Listing->addChild('title', $property->title);

            // $Listing->addChild('reference_number', $property->id);

            if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
                $offering_type = 'RP';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
                $offering_type = 'RP';
            elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
                $offering_type = 'SP';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
                $offering_type = 'SP';
            if (empty($offering_type))
                continue;
            if (empty($offering_type))
                continue;
            $Listing->addChild('type', $offering_type);
            $subtype = 'VH';

            if ($property->category->name == 'Apartment' || $property->category->name == 'Falt')
                $subtype = 'AP';
            if ($property->category->name == 'Villa' || $property->category->name == 'House')
                $subtype = 'VH';
            if ($property->category->name == 'Mutiple Units' || $property->category->name == 'Buildings')
                $subtype = 'BU';
            if ($property->category->name == 'Land' && ($property->purpose == 'Sale' || $property->purpose == 'Commercial Sale'))
                $subtype = 'LA';
            if ($property->category->name == 'Commercial property' || $property->purpose == 'Commercial Rent' || $property->purpose == 'Commercial Sale')
                $subtype = 'CO';

            $Listing->addChild('subtype', $subtype);

            if ($subtype == 'CO') {
                $commercial_type = 'RE';
                if ($property->category->name == 'Retail')
                    $commercial_type = 'RE';
                if ($property->category->name == 'Office')
                    $commercial_type = 'OF';
                if ($property->category->name == 'Industrial')
                    $commercial_type = 'IN';
                if ($property->category->name == 'Staff Accommodation')
                    $commercial_type = 'ST';
                $Listing->addChild('commercialtype', $subtype);
            }
            $Listing->addChild('refno', $property->Property_Ref_No);

            $property->title = str_replace("&", "and", $property->title);
            $Listing->addChild('title', $property->title);
            $content = $Listing->addChild('description');

            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $child_node->appendChild($child_owner->createCDATASection($property->description));
            }
            $amenities = array();
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $amenities[] = $feature->short_code;
            }
            if (!empty($amenities)) {
                $amenities = implode("|", $amenities);
                $Listing->addChild('privateamenities', $amenities);
            }
            $Listing->addChild('size', $property->square);
            $Listing->addChild('sizeunit', 'SqFt');
            $Listing->addChild('price', $property->price);
            if ($offering_type == 'RP' && $property->rent_cycle == 'year')
                $Listing->addChild('rentpriceterm', 'YR');
            if ($offering_type == 'RP' && $property->rent_cycle == 'month')
                $Listing->addChild('rentpriceterm', 'MO');

            if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
                $number_bedroom =  '0';
            elseif ($property->number_bedroom == 'N/A')
                $number_bedroom =  '0';
            else
                $number_bedroom = $property->number_bedroom;

            if ($number_bedroom == 0 && $subtype == 'VH') {
            } else {
                $Listing->addChild('bedrooms', $number_bedroom);
            }
            $Listing->addChild('bathrooms', $property->number_bathroom);
            $Listing->addChild('lastupdated', Carbon::parse($property->updated_at)->toDateTimeString());
            // $Listing->addChild('developer', $property->number_bathroom);
            $Listing->addChild('locationtext', $property->Community);
            $Listing->addChild('permit_number', $property->permit_number);
            $Listing->addChild('geopoint', $property->lat . ',' . $property->long);
            $Listing->addChild('city', '2');
            if (!empty($property->images)) {
                $img = array();
                foreach ($property->images as $image) {
                    $img[] = $images->addChild('url', get_object_image($image));
                }
                if (!empty($img)) {
                    $imgs = implode("|", $img);
                    $Listing->addChild('photos', $imgs);
                }
            }

            /*$Listing->addChild('contactnumber', $property->agent->phone);
            $Listing->addChild('contactemail', $property->agent->email);*/

            if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
                $agent_profile = Agent::where('id', 10)->first();
                if (!empty($agent_profile)) {
                    $Listing->addChild('contactnumber', $agent_profile->phone);
                    $Listing->addChild('contactemail', $agent_profile->email);
                }
            } else if (!empty($property->agent->rera_permit)) {
                $Listing->addChild('contactnumber', $property->agent->phone);
                $Listing->addChild('contactemail', $property->agent->email);
            } else {
                $agent_profile = Agent::where('id', 3)->first();
                if (!empty($agent_profile)) {
                    $Listing->addChild('contactnumber', $agent_profile->phone);
                    $Listing->addChild('contactemail', $agent_profile->email);
                }
            }
        }

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/dubizzle_feed.xml');
        echo "Dubizzle XML Generated Successfully";

        $date = new \DateTime();
        $date->modify('-48 hours');
        $formatted_date = $date->format('Y-m-d H:i:s');
        $properties = Property::where('dubizzle_feed', 1)->where('moderation_status', 'approved')->where(
            function ($q) use ($formatted_date) {
                $q->where('updated_at', '>=', $formatted_date)
                ->orWhere('created_at', '>=', $formatted_date);
            }
        )->get();
        $xml = new \SimpleXMLElement('<dubizzlepropertyfeed/>');
        $Listings = array();
        foreach ($properties as $property) {
            if ($property->dubizzle_feed == 0)
                continue;
            $Listing = $xml->addChild('property');

            /*$Listing->addAttribute('last_update', Carbon::parse($property->updated_at)->toDateTimeString());*/

            $Listing->addChild('status', $property->moderation_status == 'pending' ? 'deleted' : 'vacant');


            // $Listing->addChild('name', $property->name);
            // $Listing->addChild('title', $property->title);

            // $Listing->addChild('reference_number', $property->id);
            if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
                $offering_type = 'RP';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
                $offering_type = 'RP';
            elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
                $offering_type = 'SP';
            else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
                $offering_type = 'SP';
            if (empty($offering_type))
                continue;
            if (empty($offering_type))
                continue;
            if (empty($offering_type))
                continue;
            $Listing->addChild('type', $offering_type);
            $subtype = 'VH';

            if ($property->category->name == 'Apartment' || $property->category->name == 'Falt')
                $subtype = 'AP';
            if ($property->category->name == 'Villa' || $property->category->name == 'House')
                $subtype = 'VH';
            if ($property->category->name == 'Mutiple Units' || $property->category->name == 'Buildings')
                $subtype = 'BU';
            if ($property->category->name == 'Land' && ($property->purpose == 'Sale' || $property->purpose == 'Commercial Sale'))
                $subtype = 'LA';
            if ($property->category->name == 'Commercial property' || $property->purpose == 'Commercial Rent' || $property->purpose == 'Commercial Sale')
                $subtype = 'CO';

            $Listing->addChild('subtype', $subtype);

            if ($subtype == 'CO') {
                $commercial_type = 'RE';
                if ($property->category->name == 'Retail')
                    $commercial_type = 'RE';
                if ($property->category->name == 'Office')
                    $commercial_type = 'OF';
                if ($property->category->name == 'Industrial')
                    $commercial_type = 'IN';
                if ($property->category->name == 'Staff Accommodation')
                    $commercial_type = 'ST';
                $Listing->addChild('commercialtype', $subtype);
            }
            $Listing->addChild('refno', $property->Property_Ref_No);
            $property->title = str_replace("&", "and", $property->title);
            $Listing->addChild('title', $property->title);
            $content = $Listing->addChild('description');

            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $child_node->appendChild($child_owner->createCDATASection($property->description));
            }
            $amenities = array();
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $amenities[] = $feature->short_code;
            }
            if (!empty($amenities)) {
                $amenities = implode("|", $amenities);
                $Listing->addChild('privateamenities', $amenities);
            }
            $Listing->addChild('size', $property->square);
            $Listing->addChild('sizeunit', 'SqFt');
            $Listing->addChild('price', $property->price);
            if ($offering_type == 'RP' && $property->rent_cycle == 'year')
                $Listing->addChild('rentpriceterm', 'YR');
            if ($offering_type == 'RP' && $property->rent_cycle == 'month')
                $Listing->addChild('rentpriceterm', 'MO');

            if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
                $number_bedroom =  '0';
            elseif ($property->number_bedroom == 'N/A')
                $number_bedroom =  '0';
            else
                $number_bedroom = $property->number_bedroom;

            if ($number_bedroom == 0 && $subtype == 'VH') {
            } else {
                $Listing->addChild('bedrooms', $number_bedroom);
            }
            $Listing->addChild('bathrooms', $property->number_bathroom);
            $Listing->addChild('lastupdated', Carbon::parse($property->updated_at)->toDateTimeString());
            // $Listing->addChild('developer', $property->number_bathroom);
            $Listing->addChild('locationtext', $property->Community);
            $Listing->addChild('permit_number', $property->permit_number);
            $Listing->addChild('geopoint', $property->lat . ',' . $property->long);
            $Listing->addChild('city', '2');
            if (!empty($property->images)) {
                $img = array();
                foreach ($property->images as $image) {
                    $img[] = $images->addChild('url', get_object_image($image));
                }
                if (!empty($img)) {
                    $imgs = implode("|", $img);
                    $Listing->addChild('photos', $imgs);
                }
            }

            /*$Listing->addChild('contactnumber', $property->agent->phone);
            $Listing->addChild('contactemail', $property->agent->email);*/

            if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
                $agent_profile = Agent::where('id', 10)->first();
                if (!empty($agent_profile)) {
                    $Listing->addChild('contactnumber', $agent_profile->phone);
                    $Listing->addChild('contactemail', $agent_profile->email);
                }
            } else if (!empty($property->agent->rera_permit)) {
                $Listing->addChild('contactnumber', $property->agent->phone);
                $Listing->addChild('contactemail', $property->agent->email);
            } else {
                $agent_profile = Agent::where('id', 3)->first();
                if (!empty($agent_profile)) {
                    $Listing->addChild('contactnumber', $agent_profile->phone);
                    $Listing->addChild('contactemail', $agent_profile->email);
                }
            }
        }
        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/dubizzle_recent_feed.xml');
        echo "Dubizzle XML Generated Successfully";
    }

    /**
     * @param Request $request
     * @param PropertyInterface $propertyRepository
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse|\Response
     */
    public function getProperties(
        Request $request,
        PropertyInterface $propertyRepository,
        CategoryInterface $categoryRepository,
        BaseHttpResponse $response
    ) {
        SeoHelper::setTitle(__('Properties'));
        SeoHelper::addMeta('keywords', theme_option('properties_page_keywords'));

        $filters = [
            'keyword'     => $request->input('k'),
            'type'     => $request->input('type'),
            'purpose'     => $request->input('purpose'),
            'property_type'     => $request->input('property_type'),
            'rent_cycle'     => $request->input('rent_cycle'),
            'viewings'     => $request->input('viewings'),
            'bedroom'     => $request->input('bedroom'),
            'bathroom'    => $request->input('bathroom'),
            'floor'       => $request->input('floor'),
            'min_price'   => $request->input('min_price'),
            'max_price'   => $request->input('max_price'),
            'min_area'   => $request->input('min_area'),
            'max_area'   => $request->input('max_area'),
            'min_area'  => $request->input('min_area'),
            'max_square'  => $request->input('max_square'),
            'min_bed'   => $request->input('min_bed'),
            'max_bed'   => $request->input('max_bed'),
            'project'     => $request->input('project'),
            'sort'     => $request->input('sort'),
            'amenities'   => $request->input('amenities'),
            'category_id' => $request->input('property_type'),
            'location' => (is_array($request->input('location')) ? $request->input('location', []) : $request->input('location')),
            'city'        => $request->input('city'),
            'completion_status'        => $request->input('completion_status'),
        ];



        $params = [
            'paginate' => [
                'per_page'      => theme_option('number_of_properties_per_page', 12),
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => [],
        ];

        $properties = $propertyRepository->getProperties($filters, $params);
        $result_cats = $properties['cats'];
        $properties = $properties['props'];

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add(__('Properties'), route('public.properties'));

        if ($request->ajax()) {
            return $response->setData(Theme::partial('search-suggestion', ['items' => $properties]));
        }

        $categories = $categoryRepository->pluck('re_categories.name', 're_categories.id');
        $featureRepository = app(FeatureInterface::class);
        $locations = DB::table('re_properties')->distinct()->get(['location']);
        $prop_names = DB::table('re_properties')->distinct()->get(['name']);

        $master_locations = array();
        foreach ($locations as $location) {
            $master_locations[] = $location->location;
        }
        foreach ($prop_names as $location) {
            $master_locations[] = $location->name;
        }
        ksort($master_locations);

        $locations = DB::table('re_projects')->distinct()->get(['location']);
        $prop_names = DB::table('re_projects')->distinct()->get(['name']);

        $master_projects = array();
        foreach ($locations as $location) {
            $master_projects[] = $location->location;
        }
        foreach ($prop_names as $location) {
            $master_projects[] = $location->name;
        }
        $investors = DB::table('re_investors')->distinct()->get(['name']);
        foreach ($investors as $location) {
            $master_projects[] = $location->name;
        }
        ksort($master_projects);

        // dd($master_projects);

        $features = $featureRepository->pluck('re_features.name', 're_features.id');
        $categoriess = DB::table('re_categories')->get();

        return Theme::scope('properties', compact('properties', 'categories', 'categoriess', 'features', 'result_cats', 'master_locations', 'master_projects'))->render();
    }














     public function getProjectsFeed(
        Request $request,
        ProjectInterface $projectRepository,
        CategoryInterface $categoryRepository,
        BaseHttpResponse $response
    ) {
        SeoHelper::setTitle(__('Projects'));
        
        // $filters = [
        //     'keyword'     => $request->input('k'),
        //     'type'     => $request->input('type'),
        //     'purpose'     => $request->input('purpose'),
        //     'property_type'     => $request->input('property_type'),
        //     'rent_cycle'     => $request->input('rent_cycle'),
        //     'rent_cycle'     => $request->input('rent_cycle'),
        //     'bedroom'     => $request->input('bedroom'),
        //     'bathroom'    => $request->input('bathroom'),
        //     'floor'       => $request->input('floor'),
        //     'min_price'   => $request->input('min_price'),
        //     'max_price'   => $request->input('max_price'),
        //     'min_area'   => $request->input('min_area'),
        //     'max_area'   => $request->input('max_area'),
        //     'min_bed'   => $request->input('min_bed'),
        //     'max_bed'   => $request->input('max_bed'),
        //     'project'     => $request->input('project'),
        //     'sort'     => $request->input('sort'),
        //     'category_id' => $request->input('category_id'),
        //     'city'        => $request->input('city'),
        // ];

        $params = [
            'paginate' => [
                /*'per_page'      => theme_option('number_of_properties_per_page', 12),*/
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => ['re_projects.price_from' => 'ASC'],
        ];

        /*$properties = $propertyRepository->getProperties($filters, $params, false);
        $result_cats = $properties['cats'];
        $properties = $properties['props'];*/
        $properties = Project::where('xml_feed', 1)
        ->where('status', 'selling')->get();
        
        $dt = Carbon::now();
        // Property Finder XML Generate
        $xmlns = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>";
        // $xml = new \SimpleXMLElement($xmlns."\n".);
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?>'
            . '<list last_update="' . $dt->toDateTimeString() . '" listing_count="' . $properties->count() . '"></list>');
        $Listings = array();
        foreach ($properties as $property) {
            // if($property->moderation_status == 'pending')
            // continue;
            $Listing = $xml->addChild('property');

            $Listing->addAttribute('last_update', Carbon::parse($property->updated_at)->toDateTimeString());
            if (empty($property->project_ref_number))
                continue;
            $Listing->addChild('reference_number', $property->project_ref_number);
            if (empty($property->permit_number))
                continue;
            $Listing->addChild('permit_number', $property->permit_number);

            $offering_type = 'RS';
            // if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
            //     $offering_type = 'RR';
            // else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
            //     $offering_type = 'CR';
            // elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
            //     $offering_type = 'RS';
            // else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
            //     $offering_type = 'CS';
            /*if($property->category->name == 'Land' && $property->purpose == 'Sale'){
                $offering_type = 'LS';
            }*/
            if (empty($offering_type))
                continue;
            $Listing->addChild('offering_type', $offering_type);

            if (empty($property->category))
                continue;
            $Listing->addChild('property_type', $property->category->short_code);
            if ($property->price_on_application == 1)
                $Listing->addChild('price_on_application', 'yes');
            else if ($property->price_on_application == 0 || empty($property->price_on_application))
                $Listing->addChild('price_on_application', 'no');

            $Listing->addChild('price', $property->price_from);
            if ($property->service_charges == 1){
               $Listing->addChild('service_charge', $property->service_charges);
            }
            if ($property->Cheques){
                $Listing->addChild('cheques', $property->Cheques);
            }
            if ($property->dubaiLocation){
                $Listing->addChild('city', $property->dubaiLocation->city);
            }
            else{
                $Listing->addChild('city', $property->city->name);
            }

            if ($property->dubaiLocation){
                $Listing->addChild('community', $property->dubaiLocation->community);
            }
            else{
                $Listing->addChild('community', $property->Community);
            }
           

            try{
                if ($property->dubaiLocation){
                    $Listing->addChild('sub_community', htmlspecialchars($property->dubaiLocation->subcommunity));
                }
                else{
                    $Listing->addChild('sub_community', htmlspecialchars($property->subcommunity));
                }
            
            }catch(Exception $e){
                echo 'experience';exit;
            }
            $Listing->addChild('property_name', htmlspecialchars($property->name));
            $Listing->addChild('project_name', htmlspecialchars($property->name));
            $Listing->addChild('title_en', htmlspecialchars($property->name));
            if(empty($property->content)){
                continue;
            }
            $content = $Listing->addChild('description_en');
            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $description = str_replace("<br />
                    &bull;", "&bull;", $property->content);
                // $description = str_replace("<br />", "", $property->description);
                $dess = $child_owner->createCDATASection($description);
                // dd($dess);
                $child_node->appendChild($dess);
            }

            $amenities = array();
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $amenities[] = $feature->short_code;
            }
            if (!empty($amenities)) {
                $amenities = implode(",", $amenities);
                $Listing->addChild('private_amenities', $amenities);
            }
            // $Listing->addChild('plot_size', $property->square);
            if(empty($property->area_from)){
                continue;
            }
            $Listing->addChild('size', $property->area_from);

            if(empty($property->number_bedroom)){
                continue;
            }
            if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
                $Listing->addChild('bedroom', 'studio');
            else
                $Listing->addChild('bedroom', $property->number_bedroom);

            $Listing->addChild('bathroom', $property->number_bathroom);

                $agent = $Listing->addChild('agent');
                if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
                    $agent_profile = Agent::where('id', 10)->first();
                    if (!empty($agent_profile)) {
                        $agent->addChild('id', $agent_profile->id);
                        $agent->addChild('name', $agent_profile->name);
                        $agent->addChild('phone', $agent_profile->phone);
                        $agent->addChild('email', $agent_profile->email);
                        $agent->addChild('license_no', $agent_profile->rera_permit);
                        $agent->addChild('info', $property->agent->title);
                        $agent->addChild('photo', get_object_image($agent_profile->profile_image));
                    }
                } else if (!empty($property->agent->rera_permit)) {
                    $agent->addChild('id', $property->agent->id);
                    $agent->addChild('name', $property->agent->name);
                    $agent->addChild('phone', $property->agent->phone);
                    $agent->addChild('email', $property->agent->email);
                    $agent->addChild('license_no', $agent->rera_permit);
                    $agent->addChild('info', $property->agent->title);
                    $agent->addChild('photo', get_object_image($property->agent->profile_image));
                } else {
                    $agent_profile = Agent::where('id', 3)->first();
                    if (!empty($agent_profile)) {
                        $agent->addChild('id', $agent_profile->id);
                        $agent->addChild('name', $agent_profile->name);
                        $agent->addChild('phone', $agent_profile->phone);
                        $agent->addChild('email', $agent_profile->email);
                        $agent->addChild('license_no', $agent_profile->rera_permit);
                        $agent->addChild('info', $property->agent->title);
                        $agent->addChild('photo', get_object_image($agent_profile->profile_image));
                    }
                }

                $Listing->addChild('floor', $property->number_floor);
                // $Listing->addChild('parking', $property->Parking);

                $images = $Listing->addChild('photo');
                if (!empty($property->images)) {
                    foreach ($property->images as $image) {
                        $img = $images->addChild('url', get_object_image($image));
                        $img->addAttribute("last_updated", Carbon::parse($property->updated_at)->toDateTimeString());
                        // $img->addAttribute('watermark', 'yes');
                    }
                }
                $Listing->addChild('geopoints', $property->long . ',' . $property->lat);
       

         
       
            if ($property->investor){
                $Listing->addChild('developer', $property->investor->name);
            }
            $Listing->addChild('furnished', 'No');
    
            $Listing->addChild('completion_status', 'off_plan');
            // if (empty($property->completion_status))
            //     $Listing->addChild('completion_status', 'completed');
            // else if ($property->completion_status == 'completed_property')
            //     $Listing->addChild('completion_status', 'completed');
            // else if ($property->completion_status == 'off_plan' || $property->completion_status == 'offPlan')
            //     $Listing->addChild('completion_status', 'off_plan');


        }
        // $xml->asXML('php://output');

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/project_pf_feed.xml');
        echo "Property Finder XML Generated Successfully For Projects\n";
        // exit;

        $properties = Project::where('bayut_feed', 1)->where('status', 'selling')->get();
        $xml = new \SimpleXMLElement('<Properties />');
        $Listings = array();
        foreach ($properties as $property) {
            // if($property->moderation_status == 'pending')
            // continue;
            $Listing = $xml->addChild('Property');
            if (empty($property->project_ref_number))
                continue;
            $Listing->addChild('Property_Ref_No', $property->project_ref_number);
            if (empty($property->permit_number))
                continue;
            $Listing->addChild('Permit_Number', $property->permit_number);

            // $offering_type = null;
            // // if ($property->living_type == 'residential' && $property->purpose ==  'Rent')
            // //     $offering_type = 'RR';
            // // else if ($property->living_type == 'commercial' && $property->purpose ==  'Rent')
            // //     $offering_type = 'CR';
            // // elseif ($property->living_type == 'residential' && $property->purpose ==  'Sale')
            // //     $offering_type = 'RS';
            // // else if ($property->living_type == 'commercial' && $property->purpose ==  'Sale')
            // //     $offering_type = 'CS';
            // /*if($property->category->name == 'Land' && $property->purpose == 'Sale'){
            //     $offering_type = 'LS';
            // }*/
            // if (empty($offering_type))
            //     continue;
            // $Listing->addChild('offering_type', $offering_type);

            if (empty($property->category))
                continue;
            $Listing->addChild('Property_Type', $property->category->short_code);
         

            if($property->is_deleted){
                $Listing->addChild('Property_Status', 'deleted');
            }
            else{
                $Listing->addChild('Property_Status', 'live');
            }
            $Listing->addChild('Property_purpose', 'Buy');
            $Listing->addChild('Price', $property->price_from);
    
            if ($property->dubaiLocation){
                $Listing->addChild('City', $property->dubaiLocation->city);
            }
            else{
                $Listing->addChild('City', $property->city->name);
            }

            if ($property->dubaiLocation){
                $Listing->addChild('Locality', $property->dubaiLocation->community);
            }
            else{
                $Listing->addChild('Locality', $property->Community);
            }
           

            try{
                if ($property->dubaiLocation){
                    $Listing->addChild('Sub_Locality', htmlspecialchars($property->dubaiLocation->subcommunity));
                }
                else{
                    $Listing->addChild('Sub_Locality', htmlspecialchars($property->subcommunity));
                }
            
            }catch(Exception $e){
                echo 'experience';exit;
            }
         
            $Listing->addChild('Property_Title', htmlspecialchars($property->name));
            if(empty($property->content)){
                continue;
            }
            $content = $Listing->addChild('Property_Description');
            if ($content !== NULL) {
                $child_node = dom_import_simplexml($content);
                $child_owner = $child_node->ownerDocument;
                $description = str_replace("<br />
                    &bull;", "&bull;", $property->content);
                // $description = str_replace("<br />", "", $property->description);
                $dess = $child_owner->createCDATASection($description);
                // dd($dess);
                $child_node->appendChild($dess);
            }

            $amenities = array();
            $feature = $Listing->addChild('Features');
            foreach ($property->features as $feature) {
                if (!empty($feature->short_code))
                    $feature->addChild('Feature', $feature->name);
            }
         
            if($property->completion_status == 'off_plan' || $property->completion_status == 'Offplan'){
                $Listing->addChild('Off_plan', 'yes');
                $Listing->addChild('offplanDetails_saleType', 'New');  //New     OR   // Resale
                $Listing->addChild('offplanDetails_dldWaiver', $property->dld_waiver);
                // $Listing->addChild('offplanDetails_originalPrice', $property->price_from);  //Only For Resale
                // $Listing->addChild('offplanDetails_amountPaid', $property->price_from);  //Only For Resale
            }
            else{
                $Listing->addChild('Off_plan', 'no');
            }

            $portal = $Listing->addChild('Portals');
            $portal->addChild('Portal', 'Bayut');
            $portal->addChild('Portal', 'Dubizzle');

            $Listing->addChild('Last_Updated', Carbon::parse($property->updated_at)->toDateTimeString());

            if(empty($property->area_from)){
                continue;
            }
            $Listing->addChild('Property_Size', $property->area_from);
            $Listing->addChild('Property_Size_Unit', 'SQFT');
            $Listing->addChild('plotArea', $property->area_from);
            $Listing->addChild('Furnished', 'No');

            if(empty($property->number_bedroom)){
                continue;
            }
            if ($property->number_bedroom == 'ST' || $property->number_bedroom == '0')
                $Listing->addChild('Bedrooms', 'studio');
            else
                $Listing->addChild('Bedrooms', $property->number_bedroom);

            $Listing->addChild('Bathrooms', $property->number_bathroom);

                if (!empty($property->agent->abdullah_team) && $property->agent->abdullah_team == 1) {
                    $agent_profile = Agent::where('id', 10)->first();
                    if (!empty($agent_profile)) {
                        $Listing->addChild('Listing_Agent', $agent_profile->name);
                        $Listing->addChild('Listing_Agent_Phone', $agent_profile->phone);
                        $Listing->addChild('Listing_Agent_Email', $agent_profile->email);
                    }
                } 
                else if (!empty($property->agent->rera_permit)) {
                        $Listing->addChild('Listing_Agent', $property->agent->name);
                        $Listing->addChild('Listing_Agent_Phone', $property->agent->phone);
                        $Listing->addChild('Listing_Agent_Email', $property->agent->email);
                } else {
                    $agent_profile = Agent::where('id', 3)->first();
                    if (!empty($agent_profile)) {
                        $Listing->addChild('Listing_Agent', $agent_profile->name);
                        $Listing->addChild('Listing_Agent_Phone', $agent_profile->phone);
                        $Listing->addChild('Listing_Agent_Email', $agent_profile->email);
                    }
                }


                $images = $Listing->addChild('Images');
                if (!empty($property->images)) {
                    foreach ($property->images as $image) {
                        $img = $images->addChild('Image', get_object_image($image));
                    }
                }
           

        }
        // $xml->asXML('php://output');

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        $dom->save('feed/project_bayut_feed.xml');
        echo "Byut XML Generated Successfully\n";





    }

    /**
     * @return \Illuminate\Http\Response|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function contact()
    {
        SeoHelper::setTitle(__('Contact'));
        $page = Page::where('name', 'Contact')->first();
        if($page){
            // dd($page);
            $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
            if($seo){
                $mv = $seo->meta_value;
                if(!empty($mv)){
                    $mv = $mv[0];
                    SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                    if(isset($mv['seo_tags']))
                        SeoHelper::addMeta('keywords', $mv['seo_tags']);
                }
            }
            
        }
        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add(__('Contact'), route('public.contact'));

        return Theme::scope('contact')->render();
    }

    /**
     * @param Request $request
     * @param CareerInterface $careerRepository
     * @return \Illuminate\Http\Response|\Response
     */
    public function careers(Request $request, CareerInterface $careerRepository)
    {
        SeoHelper::setTitle(__('Careers'));
        $page = Page::where('name', 'Careers')->first();
        if($page){
            // dd($page);
            $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
            if($seo){
                $mv = $seo->meta_value;
                if(!empty($mv)){
                    $mv = $mv[0];
                    SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                    if(isset($mv['seo_tags']))
                        SeoHelper::addMeta('keywords', $mv['seo_tags']);
                }
            }
            
        }

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add(__('Careers'), route('public.careers'));

        $agents = Agent::where(['group' => 'Directors', 'status' => 'published'])->orderby('group')->get();

        $careers = $careerRepository->advancedGet([
            'condition' => [
                'careers.status' => BaseStatusEnum::PUBLISHED,
            ],
            'paginate'  => [
                'per_page'      => 10,
                'current_paged' => $request->input('page', 1),
            ],
            'order_by'  => ['careers.created_at' => 'DESC'],
        ]);

        return Theme::scope('careers', compact('careers', 'agents'))->render();
    }

    public function about(Request $request, CareerInterface $careerRepository)
    {
        $page = Page::where('name', 'About')->first();
        if($page){
            // dd($page);
            $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
            if($seo){
                $mv = $seo->meta_value;
                if(!empty($mv)){
                    $mv = $mv[0];
                    SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                    if(isset($mv['seo_tags']))
                        SeoHelper::addMeta('keywords', $mv['seo_tags']);
                }
            }
            
        }

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add(__('About'), route('public.about'));


        return Theme::scope('about')->render();
    }

    public function blog(Request $request)
    {
        SeoHelper::setTitle(__('Real Estate Blog'));
        $page = Page::where('name', 'Blog')->first();
        if($page){
            // dd($page);
            $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
            if($seo){
                $mv = $seo->meta_value;
                if(!empty($mv)){
                    $mv = $mv[0];
                    SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                    if(isset($mv['seo_tags']))
                        SeoHelper::addMeta('keywords', $mv['seo_tags']);
                }
            }
            
        }
        
        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add(__('Blog'), route('public.blog'));

        $postRepository = app(PostInterface::class);
        $posts = $postRepository->advancedGet([
            'condition' => [
                'posts.status' => BaseStatusEnum::PUBLISHED,
            ],
            'order_by' => ['posts.created_at' => 'DESC'],
        ]);
        $posts_right = $postRepository->advancedGet([
            'condition' => [
                'posts.status' => BaseStatusEnum::PUBLISHED,
            ],
            'take' => 3,
            'order_by' => ['posts.created_at' => 'ASC'],
        ]);


        return Theme::scope('blog', compact('posts', 'posts_right'))->render();
    }


    public function team(Request $request, CareerInterface $careerRepository)
    {
     SeoHelper::setTitle(__('About Springfield Team'));
     $page = Page::where('name', 'Team')->first();
     if($page){
            // dd($page);
        $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    SeoHelper::addMeta('keywords', $mv['seo_tags']);
            }
        }

    }
    SeoHelper::setTitle(__('The Most Reliable Real Estate Team in Dubai'));

    $Management = Agent::where('group', 'Management')->where('status', 'published')->orderby('sort_order')->get();
    $Directors = Agent::where('group', 'Directors')->where('status', 'published')->orderby('sort_order')->get();
    $Senior_Advisors = Agent::where('group', 'Senior Advisors')->where('status', 'published')->orderby('sort_order')->get();
    $Advisors = Agent::where('group', 'Advisors')->where('status', 'published')->orderby('sort_order')->get();
    $sales_managers = Agent::where('group', 'Sales Managers')->where('status', 'published')->orderby('sort_order')->get();




    Theme::breadcrumb()
    ->add(__('Home'), url('/'))
    ->add(__('About'), route('public.team'));


    return Theme::scope('team', compact('Management', 'Directors', 'Senior_Advisors', 'Advisors', 'sales_managers'))->render();
}
public function social_wall(Request $request, CareerInterface $careerRepository)
{
  SeoHelper::setTitle(__('Springfield Social Presence'));
  $page = Page::where('name', 'Social Wall')->first();
  if($page){
            // dd($page);
    $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
    if($seo){
        $mv = $seo->meta_value;
        if(!empty($mv)){
            $mv = $mv[0];
            SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
            if(isset($mv['seo_tags']))
                SeoHelper::addMeta('keywords', $mv['seo_tags']);
        }
    }

}


Theme::breadcrumb()
->add(__('Home'), url('/'))
->add(__('Social Wall'), route('public.social'));


return Theme::scope('social-wall')->render();
}
public function developer_services(Request $request, CareerInterface $careerRepository)
{
    SeoHelper::setTitle(__('Springfield Developer Services'));
    $page = Page::where('name', 'Developer Services')->first();
    if($page){
            // dd($page);
        $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    SeoHelper::addMeta('keywords', $mv['seo_tags']);
            }
        }

    }


    Theme::breadcrumb()
    ->add(__('Home'), url('/'))
    ->add(__('Developer Services'), route('public.developer_services'));


    return Theme::scope('developer-services')->render();
}
public function developers_list(Request $request, PropertyInterface $propertyRepository)
{
    SeoHelper::setTitle(__('Dubai Developers List'));
    $page = Page::where('name', 'Dubai Developers List')->first();
    if($page){
            // dd($page);
        $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    SeoHelper::addMeta('keywords', $mv['seo_tags']);
            }
        }

    }
    $area = $request->query("area");

    if(!empty($area)){
            //Get developers of this area only
        SeoHelper::setTitle(__( ucwords($area).' Developers List'));
    }
    $area = ucwords($area);


    Theme::breadcrumb()
    ->add(__('Home'), url('/'))
    ->add(__($area.' Developers List'), route('public.developers_list'));

    $developers = Property::groupBy("company")->selectRaw("company as developer, count(id) as projects, min(price) as minprice, max(price) as maxprice, avg(price) as avgprice");
    if(!empty($area)){
        $developers->where("community", $area);
    }
    $developers = $developers->get();

        // dd($developers);

    if(empty($area)){
        $area = 'Dubai';
    }
    return Theme::scope('developers-list', compact('developers', 'area'))->render();
}


public function areas_list(Request $request, PropertyInterface $propertyRepository)
{
    SeoHelper::setTitle(__('Dubai Developers List'));   
    $page = Page::where('name', 'Areas List')->first();
    if($page){
            // dd($page);
        $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    SeoHelper::addMeta('keywords', $mv['seo_tags']);
            }
        }

    }


    Theme::breadcrumb()
    ->add(__('Home'), url('/'))
    ->add(__('Developers List'), route('public.developers_list'));

    $developers = Property::groupBy("community")
    ->selectRaw("community as area, count(id) as projects, min(price) as minprice, max(price) as maxprice, avg(price) as avgprice")
    ->orderBy("projects", "desc")
    ->skip(0)->take(9)
    ->get();

        // dd($developers);


    return Theme::scope('areas-list', compact('developers'))->render();
}


public function prop_mgmgt_services(Request $request, CareerInterface $careerRepository)
{
    SeoHelper::setTitle(__('Springfield Property Management Services'));
    $page = Page::where('name', 'Property Management Services')->first();
    if($page){
            // dd($page);
        $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    SeoHelper::addMeta('keywords', $mv['seo_tags']);
            }
        }

    }


    Theme::breadcrumb()
    ->add(__('Home'), url('/'))
    ->add(__('Property Management  Services'), route('public.property_mgmt'));


    return Theme::scope('property-management-services')->render();
}
public function snagging_handover_services(Request $request, CareerInterface $careerRepository)
{
    SeoHelper::setTitle(__('Springfield Snagging & Handover Services'));
    $page = Page::where('name', 'Snagging Handover Services')->first();
    if($page){
            // dd($page);
        $seo = MetaBox::where('reference_type', 'Botble\Page\Models\Page')->where('reference_id', $page->id)->first();
        if($seo){
            $mv = $seo->meta_value;
            if(!empty($mv)){
                $mv = $mv[0];
                SeoHelper::setTitle($mv['seo_title'])->setDescription(Str::words($mv['seo_description'], 120));
                if(isset($mv['seo_tags']))
                    SeoHelper::addMeta('keywords', $mv['seo_tags']);
            }
        }

    }


    Theme::breadcrumb()
    ->add(__('Home'), url('/'))
    ->add(__('Snagging & Handover Services'), route('public.snagging'));


    return Theme::scope('snagging-handover-services')->render();
}

    /**
     * @param $key
     * @param CareerInterface $careerRepository
     * @param SlugInterface $slugRepository
     * @return \Illuminate\Http\Response|\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function career($key, CareerInterface $careerRepository, SlugInterface $slugRepository)
    {

        $slug = $slugRepository->getFirstBy(['key' => $key, 'prefix' => SlugHelper::getPrefix(Career::class)]);

        $career = $careerRepository->getFirstBy([
            'id'     => $slug->reference_id,
            'status' => BaseStatusEnum::PUBLISHED,
        ]);

        SeoHelper::setTitle(__('Careers') . ' - ' . $career->name)
        ->setDescription(Str::limit($career->description, 120));
        SeoHelper::addMeta('keywords', $this->get_keywords('Botble\Career\Models\Career', $career->id));

        $meta = new SeoOpenGraph;
        $meta->setDescription(Str::limit($career->description, 120));
        $meta->setUrl(route('public.career', $key));
        $meta->setTitle($career->name);
        $meta->setType('article');

        SeoHelper::setSeoOpenGraph($meta);

        Theme::breadcrumb()
        ->add(__('Home'), url('/'))
        ->add($career->name, route('public.career', $key));



        return Theme::scope('career', compact('career'))->render();
    }

    /**
     * @param string $slug
     * @param Request $request
     * @param ProjectInterface $projectRepository
     * @param CategoryInterface $categoryRepository
     * @return \Response
     */
    public function getProjectsByCity(
        string $slug,
        Request $request,
        ProjectInterface $projectRepository,
        CategoryInterface $categoryRepository
    ) {
        SeoHelper::setTitle(__('Projects'));

        $filters = [
            'city' => $slug,
        ];

        $params = [
            'paginate' => [
                'per_page'      => theme_option('number_of_projects_per_page', 12),
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => ['re_projects.created_at' => 'DESC'],
        ];

        $projects = $projectRepository->getProjects($filters, $params);

        $categories = $categoryRepository->pluck('re_categories.name', 're_categories.id');

        return Theme::scope('projects', compact('projects', 'categories'))->render();
    }

    /**
     * @param string $slug
     * @param Request $request
     * @param PropertyInterface $propertyRepository
     * @param CategoryInterface $categoryRepository
     * @return \Response
     */
    public function getPropertiesByCity(
        string $slug,
        Request $request,
        PropertyInterface $propertyRepository,
        CategoryInterface $categoryRepository
    ) {
        SeoHelper::setTitle(__('Properties'));



        $filters = [
            'city' => $slug,
        ];

        $params = [
            'paginate' => [
                'per_page'      => theme_option('number_of_properties_per_page', 12),
                'current_paged' => $request->input('page', 1),
            ],
            'order_by' => ['re_properties.created_at' => 'DESC'],
        ];

        $properties = $propertyRepository->getProperties($filters, $params);
        foreach ($properties as $p) {
            $markAsFav = false;
            if (Auth::check()) {
                $is = \App\FavouriteProperty::where([
                    ['user_id' => Auth::id()],
                    ['property_id' => $p->id]
                ])->first();

                //append
                if ($is) {

                    $markAsFav = true;
                }
            }

            $p->put('isPropertyFavourite', $markAsFav);
        }


        ///
        $categories = $categoryRepository->pluck('re_categories.name', 're_categories.id');

        return Theme::scope('properties', compact('properties', 'categories'))->render();
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function ajaxGetProperties(Request $request, BaseHttpResponse $response)
    {
        $properties = [];
        switch ($request->input('type')) {
            case 'related':
            $properties = app(PropertyInterface::class)
            ->getRelatedProperties(
                $request->input('property_id'),
                theme_option('number_of_related_properties', 8)
            );
            break;
            case 'rent':
            $properties = app(PropertyInterface::class)->getPropertiesByConditions(
                [
                    're_properties.is_featured'       => true,
                    're_properties.type'              => PropertyTypeEnum::RENT,
                    ['re_properties.status', 'IN', [PropertyStatusEnum::RENTING, PropertyStatusEnum::RENTED]],
                    're_properties.moderation_status' => ModerationStatusEnum::APPROVED,
                ],
                theme_option('number_of_properties_for_sale', 8),
                ['currency']
            );
            break;
            case 'sale':
            $properties = app(PropertyInterface::class)->getPropertiesByConditions(
                [
                    're_properties.is_featured'       => true,
                    're_properties.type'              => PropertyTypeEnum::SALE,
                    ['re_properties.status', 'IN', [PropertyStatusEnum::SELLING, PropertyStatusEnum::SOLD, PropertyStatusEnum::PRE_SALE]],
                    're_properties.moderation_status' => ModerationStatusEnum::APPROVED,
                ],
                theme_option('number_of_properties_for_sale', 8),
                ['currency']
            );
            break;
            case 'project-properties-for-sell':
            $properties = app(PropertyInterface::class)->getPropertiesByConditions(
                [
                    're_properties.project_id'        => $request->input('project_id'),
                    're_properties.type'              => PropertyTypeEnum::SALE,
                    ['re_properties.status', 'IN', [PropertyStatusEnum::SELLING, PropertyStatusEnum::SOLD, PropertyStatusEnum::PRE_SALE]],
                    're_properties.moderation_status' => ModerationStatusEnum::APPROVED,
                ],
                theme_option('number_of_properties_for_sale', 8),
                ['currency']
            );
            break;
            case 'project-properties-for-rent':
            $properties = app(PropertyInterface::class)->getPropertiesByConditions(
                [
                    're_properties.project_id'        => $request->input('project_id'),
                    're_properties.type'              => PropertyTypeEnum::RENT,
                    ['re_properties.status', 'IN', [PropertyStatusEnum::RENTING, PropertyStatusEnum::RENTED]],
                    're_properties.moderation_status' => ModerationStatusEnum::APPROVED,
                ],
                theme_option('number_of_properties_for_sale', 8),
                ['currency']
            );
            break;
        }

        return $response
        ->setData(PropertyResource::collection($properties))
        ->toApiResponse();
    }

    /**
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse|\Illuminate\Http\RedirectResponse|\Illuminate\Http\Resources\Json\JsonResource
     */
    public function ajaxGetPosts(BaseHttpResponse $response)
    {
        $posts = app(PostInterface::class)->getFeatured(4);

        return $response
        ->setData(PostResource::collection($posts))
        ->toApiResponse();
    }
}
