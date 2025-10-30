<?php

namespace Botble\RealEstate\Forms;

use Assets;
use Botble\Base\Forms\FormAbstract;
use Botble\Location\Repositories\Interfaces\CityInterface;
use Botble\RealEstate\Repositories\Interfaces\CurrencyInterface;
use Botble\RealEstate\Repositories\Interfaces\FeatureInterface;
use Botble\RealEstate\Repositories\Interfaces\InvestorInterface;
use Botble\RealEstate\Repositories\Interfaces\AgentInterface;
use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\RealEstate\Forms\Fields\LocationField;
use Botble\RealEstate\Http\Requests\ProjectRequest;

use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Throwable;

class ProjectForm extends FormAbstract
{

    /**
     * @var InvestorInterface
     */
    protected $investorRepository;


    /**
     * @var AgentInterface
     */
    protected $agentRepository;

    /**
     * @var FeatureInterface
     */
    protected $featureRepository;

    /**
     * @var CurrencyInterface
     */
    protected $currencyRepository;

    /**
     * @var CityInterface
     */
    protected $cityRepository;

    /**
     * @var CategoryInterface
     */
    protected $categoryRepository;

    /**
     * ProjectForm constructor.
     * @param InvestorInterface $investorRepository
     * @param FeatureInterface $featureRepository
     * @param CurrencyInterface $currencyRepository
     * @param CityInterface $cityRepository
     * @param CategoryInterface $categoryRepository
     */
    public function __construct(
        InvestorInterface $investorRepository,
        AgentInterface $agentRepository,
        FeatureInterface $featureRepository,
        CurrencyInterface $currencyRepository,
        CityInterface $cityRepository,
        CategoryInterface $categoryRepository
    ) {
        parent::__construct();
        $this->investorRepository = $investorRepository;
        $this->agentRepository = $agentRepository;
        $this->featureRepository = $featureRepository;
        $this->currencyRepository = $currencyRepository;
        $this->cityRepository = $cityRepository;
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * @return mixed|void
     * @throws Throwable
     */
    public function buildForm()
    {
        Assets::addStyles(['datetimepicker'])
        ->addScriptsDirectly('vendor/core/plugins/real-estate/js/real-estate.js')
        ->addStylesDirectly('vendor/core/plugins/real-estate/css/real-estate.css');

      
    

        $investors = \Botble\RealEstate\Models\Investor::whereNotNull('description')
        // ->whereNotNull('banner_image')
        ->whereHas('slug', function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\Investor')
                      ->where('prefix', 'investors');
        })
        ->pluck('name', 'id')
        ->toArray();

        $agents = $this->agentRepository->pluck('name', 'id');

        $currencies = $this->currencyRepository->pluck('currencies.title', 'currencies.id');
        $cities = $this->cityRepository->pluck('cities.name', 'cities.id');
        $categories = $this->categoryRepository->pluck('re_categories.name', 're_categories.id');

        $communities = \Botble\RealEstate\Models\DubaiLocations::whereNull('subcommunity')
        ->whereNull('property')
        // ->whereNotNull('content')
        // ->whereNotNull('banner_image')
        ->whereHas('slug', function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                      ->where('prefix', 'communities');
        })
        ->distinct()
        ->pluck('community', 'id')
        ->toArray();

     
        $selectedFeatures = [];
        if ($this->getModel()) {
            $selectedFeatures = $this->getModel()->features()->pluck('id')->all();
        }

        $features = $this->featureRepository->allBy([], [], ['re_features.id', 're_features.name']);

        if ($this->getModel()) {
            $getProject = Project::where('id', $this->getModel()->id)->first();
            if($getProject->listing_id == null){
                $canPostPF = 1;
            }
            else if($getProject->listing_id != null && $getProject->listing_state == 'draft' && $getProject->listing_state_type == 'draft'){
                $canPostPF = 1;
            }
            else{
                $canPostPF = 0;
            }
        }
        else{
            $canPostPF = 1;
        }
        $form =$this
        ->setupModel(new Project)
        ->setValidatorClass(ProjectRequest::class)
        ->withCustomFields()
        ->addCustomField('location', LocationField::class)
        ->add('name', 'text', [
            'label'      => trans('plugins/real-estate::project.form.name'),
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => trans('plugins/real-estate::project.form.name'),
                'data-counter' => 120,
            ],
        ]);
      
        if ($canPostPF) {
            $form->add('post_to_property_finder', 'onOff', [
            'label'         => 'Post to Property Finder',
            'label_attr'    => ['class' => 'control-label'],
            'default_value' => false,
            ]);
        }
      
     
        $form->add('is_featured', 'onOff', [
            'label'         => trans('core/base::forms.is_featured'),
            'label_attr'    => ['class' => 'control-label'],
            'default_value' => false,
        ])
        
    

    

        ->add('predefined_tags_section', 'html', [
            'html' => '
                <div class="form-group">
                    <label class="control-label">Predefined Tags</label>
                    <div class="predefined-tags-container">
                        <span class="predefined-tag" data-tag="title">title</span>
                         <span class="predefined-tag" data-tag="developer_name">developer_name</span>
                          <span class="predefined-tag" data-tag="category">category</span>
                           <span class="predefined-tag" data-tag="categories">categories</span>
                            <span class="predefined-tag" data-tag="completion_date">completion_date</span>
                        <span class="predefined-tag" data-tag="location">location</span>
                        <span class="predefined-tag" data-tag="amenities">amenities</span>
                        <span class="predefined-tag" data-tag="area_from">area_from</span>
                         <span class="predefined-tag" data-tag="area_to">area_to</span>
                        <span class="predefined-tag" data-tag="video">video</span>
                        <span class="predefined-tag" data-tag="starting_price">starting_price</span>
                         <span class="predefined-tag" data-tag="bedrooms">bedrooms</span>
                         <span class="predefined-tag" data-tag="bathrooms">bathrooms</span>
                         <span class="predefined-tag" data-tag="currency">currency</span>
                         <span class="predefined-tag" data-tag="floor_plan">floor_plan</span>
                        <span class="predefined-tag" data-tag="banner_image">banner_image</span>
                         <span class="predefined-tag" data-tag="images">images</span>
                     
                    </div>
                    <small class="form-text text-muted">Click any tag to insert at cursor position in the content editor</small>
                </div>
            ',
        ])



            ->add('content', 'editor', [
                'label'      => trans('core/base::forms.content'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'rows' => 4,
                     'id' => 'main-content-editor', // Specific ID for targeting
                ],
            ])
            ->add('city_id', 'customSelect', [
                'label'      => trans('plugins/real-estate::project.form.city'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => $cities,
            ])
            ->add('location', 'location', [
                'label'      => trans('plugins/real-estate::project.form.location'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => trans('plugins/real-estate::project.form.location'),
                    'data-counter' => 300,
                    'id'=>'location'
                ],
            ])
            // Add hidden lat/long fields
            ->add('lat', 'hidden', [
                'default_value' => null,
                'attr'          => ['id' => 'project-lat']
            ])
            ->add('long', 'hidden', [
                'default_value' => null,
                'attr'          => ['id' => 'project-long']
            ])
            ->add('rowOpen1', 'html', [
                'html' => '<div class="row">',
            ])
            ->add('number_block', 'number', [
                'label'      => 'Available Units',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-4',
                ],
                'attr'       => [
                    'placeholder' => 'Available Units',
        ],
    ])
       
            ->add('area_from', 'number', [
                'label'      => 'Area From',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-4',
                ],
                'attr'       => [
                    'placeholder' => 'Area From',
                ],
            ])
               ->add('area_to', 'number', [
                'label'      => 'Area To',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-4',
                ],
                'attr'       => [
                    'placeholder' => 'Area To',
                ],
            ])
            ->add('rowClose1', 'html', [
                'html' => '</div>',
            ])
            ->add('rowOpen22', 'html', [
                'html' => '<div class="row">',
            ])
            ->add('number_bedroom', 'textarea', [
                'label'      => 'Bedroom Options',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-12',
                ],
                'attr'       => [
                    'placeholder' => 'Bedrooms',
                ],
            ])
              ->add('number_bathroom', 'textarea', [
                'label'      => 'Bathroom Options',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-12',
                ],
                'attr'       => [
                    'placeholder' => 'Bathrooms',
                ],
            ])
            ->add('rowClose22', 'html', [
                'html' => '</div>',
            ])
            ->add('rowOpen33', 'html', [
                'html' => '<div class="row">',
            ])
            ->add('video', 'url', [
                'label'      => 'Video Link',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-12',
                ],
                'attr'       => [
                    'placeholder' => 'Paste Youtube Playable URL',
                ],
            ])
            ->add('rowClose33', 'html', [
                'html' => '</div>',
            ])
            ->add('rowOpen2', 'html', [
                'html' => '<div class="row">',
            ])
            ->add('price_from', 'text', [
                'label'      => 'Starting Price',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-4',
                ],
                'attr'       => [
                    'placeholder' => trans('plugins/real-estate::project.form.price_from'),
                    'class'       => 'form-control input-mask-number',
                ],
            ])
            ->add('price_to', 'text', [
                'label'      => 'Max Price',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-4',
                ],
                'attr'       => [
                    'placeholder' => trans('plugins/real-estate::project.form.price_to'),
                    'class'       => 'form-control input-mask-number',
                ],
            ])
        
            ->add('currency_id', 'customSelect', [
                'label'      => trans('plugins/real-estate::project.form.currency'),
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-4',
                ],
                'attr'       => [
                    'class' => 'form-control select-full',
                ],
                'choices'    => $currencies,
            ])
            ->add('rowClose2', 'html', [
                'html' => '</div>',
            ])
            ->addMetaBoxes([
                'brochure'    => [
                    'title'    => 'PDF Brochure',
                    'content'  => view('plugins/real-estate::partials.form-brochure',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ]
            ])
            ->addMetaBoxes([
                'floor_plans'    => [
                    'title'    => 'Floor Plans',
                    'content'  => view('plugins/real-estate::partials.form-floor-plan',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ]
            ])
          

            ->add('floor_plan_details', 'textarea', [
                'label'      => 'Floor Plan Details',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-12',
                ],
                'attr'       => [
                    'placeholder' => 'Floor Plan Details',
                ],
            ])

            

            ->addMetaBoxes([
                'qr_code'    => [
                    'title'    => 'QR Code',
                    'content'  => view('plugins/real-estate::partials.form-qr-code',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ]
            ])
            // ->addMetaBoxes([
            //     'payment_plan'    => [
            //         'title'    => 'Payment Plans',
            //         'content'  => view('plugins/real-estate::partials.form-payment-plans',
            //             ['object' => $this->getModel()])->render(),
            //         'priority' => 0,
            //     ]
            // ])
            ->addMetaBoxes([
                'payment_plan'    => [
                    'title'    => 'Payment Plans',
                    'content'  => view('plugins/real-estate::partials.project-payment-plans',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ]
            ])
            
            ->addMetaBoxes([
                'banner_image'    => [
                    'title'    => 'Banner Image',
                    'content'  => view('plugins/real-estate::partials.form-project-banner',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ]
            ])
            ->addMetaBoxes([
                'image'    => [
                    'title'    => trans('plugins/real-estate::project.form.images'),
                    'content'  => view('plugins/real-estate::partials.form-images',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ],
                'features' => [
                    'title'    => trans('plugins/real-estate::property.form.features').'/Amenities',
                    'content'  => view('plugins/real-estate::partials.form-features',
                        compact('selectedFeatures', 'features'))->render(),
                    'priority' => 1,
                ],
            ])
            ->add('content_bayut', 'editor', [
                'label'      => trans('core/base::forms.content').' Bayut',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
            ])
            ->add('content_property_finder', 'editor', [
                'label'      => trans('core/base::forms.content').' Property Finder',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
            ])
            ->add('content_dubizzel', 'editor', [
                'label'      => trans('core/base::forms.content').' Dubizzel',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
            ])
            ->add('faqs', 'textarea', [
                'label'      => 'FAQs',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-12',
                ],
                'attr'       => [
                    'placeholder' => 'FAQs',
                ],
            ])

            ->add('rowOpenAm', 'html', [
                'html' => '<div class="row">',
            ])

            ->add('amenities', 'text', [
                'label'      => 'Amenities',
                'label_attr' => ['class' => 'control-label'],
                'wrapper'    => [
                    'class' => 'form-group col-md-12',
                ],
                'attr'       => [
                    'placeholder' => 'Comma separated amenities',
                    'class'       => 'form-control ',
                ],
            ])
          

            ->add('rowCloseAM', 'html', [
                'html' => '</div>',
            ])
            ->add('status', 'customSelect', [
                'label'      => trans('core/base::tables.status'),
                'label_attr' => ['class' => 'control-label required'],
                'choices'    => ProjectStatusEnum::labels(),
            ])
            ->add('completion_status', 'customSelect', [
                'label'      => 'Completion '.trans('core/base::tables.status'),
                'label_attr' => ['class' => 'control-label required'],
                'choices'    => array('Offplan' => 'Offplan', 'Ready' => 'Ready'),
            ])
            ->add('category_id', 'customSelect', [
                'label'      => trans('plugins/real-estate::project.form.category'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => $categories,
            ])
            ->add('investor_id', 'customSelect', [
                'label'      => 'Developer',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => [0 => __('Select project developer...')] + $investors,
            ])
            ->add('agent_id', 'customSelect', [
                'label'         => 'Agent',
                'label_attr'    => ['class' => 'control-label'],
                'attr'          => [
                    'class' => 'form-control roles-list',
                ],
                'choices'       => ['' => 'Select Agent'] + $agents,
                'default_value' => null,
            ])
            ->add('date_finish', 'text', [
                'label'      => 'Completion Date',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'      => trans('plugins/real-estate::project.form.date_finish'),
                    'class'            => 'form-control ',
                    /*'data-date-format' => config('core.base.general.date_format.js.date'),*/
                ],
            ])
            ->add('new_launch', 'customSelect', [
                'label'      => 'New Launch',
                'label_attr' => ['class' => 'control-label'],
                'choices'    => array(0 => 'No', 1 => 'Yes'),
            ])
            ->add('dubai_location_id', 'customSelect', [
                'label'      => 'Community',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => $communities,
            ])
         
            ->setBreakFieldPoint('status');
        }
    }
