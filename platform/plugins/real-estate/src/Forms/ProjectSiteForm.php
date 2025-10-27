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
use Botble\RealEstate\Http\Requests\DubaiLocationRequest;
use Botble\RealEstate\Http\Requests\ProjectSiteRequest;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\ProjectSite;
use Botble\RealEstate\Models\Feature;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Throwable;

class ProjectSiteForm extends FormAbstract
{
    public function __construct(
    ) {
        parent::__construct();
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


        $logoTypes = [
            1 => 'Text',
            2 => 'Image',
         
        
        ];
     
        $bearerToken = env('HPANEL_API_KEY');
      
        $ch = curl_init('https://developers.hostinger.com/api/domains/v1/portfolio');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer {$bearerToken}",
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT        => 10,
        ]);
       
        $response = curl_exec($ch);
      
        if (curl_errno($ch)) {
            
            // handle error as needed; for now just set empty list
            $domains = [];
        } else {
              
            $data = json_decode($response, true);
           
            // 2) Filter only active domains and pluck id => domain
            $active = array_filter($data, function ($item) {
                return isset($item['status']) && $item['status'] === 'active';
            });
            // 3) Build choices in the format [ id => domain ]
            $domains = [];
            foreach ($active as $item) {
                // ensure keys exist
                if (isset($item['id'], $item['domain'])) {
                    // $domains[$item['id']] = $item['domain'];
                    $domains[$item['domain']] = $item['domain'];
                }
            }
        }

    
    
        $projects = \Botble\RealEstate\Models\Project::where('status','selling')
        ->whereNotNull('content')
      
        ->distinct()
        ->pluck('name', 'id')
        ->toArray();



        $communities = \Botble\RealEstate\Models\DubaiLocations::whereNull('subcommunity')
        ->whereNull('property')
        ->whereHas('slug', function ($query) {
                $query->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
                      ->where('prefix', 'communities');
        })
        ->distinct()
        ->pluck('community', 'id')
        ->toArray();


        $templates = \Botble\RealEstate\Models\Template::distinct()
        ->pluck('name', 'id')
        ->toArray();


        $logo_image =get_image_url(setting('admin_logo'));


        $this
        ->setupModel(new ProjectSite)
        ->setValidatorClass(ProjectSiteRequest::class)
        ->withCustomFields()
        ->setFormOption('enctype', 'multipart/form-data')
      
     
        ->add('rowOpen1', 'html', [
                'html' => '<div class="row">',
        ])
        ->add('site_type', 'customSelect', [
            'label'      => 'Site Type',
            'label_attr' => ['class' => 'control-label required'],
            'wrapper'    => [
                'class' => 'form-group col-md-6',
            ],
            'attr'       => [
                'class' => 'form-control select-full',
                'id'    => 'site_type',
            ],
            'choices'    => [
                0 => 'Project',
                1 => 'Community',
            ],
            'selected'   => old('site_type', $this->getModel()->site_type ?? 0),
        ])

        ->add('project_id', 'customSelect', [
                'label'      => 'Project',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                    'id'    => 'project_id',
                ],
                 'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'choices'    => $projects,
                'selected'   => old('project_id', $this->getModel()->project_id),
        ])


        ->add('dubai_location_id', 'customSelect', [
            'label'      => 'Community',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'class' => 'form-control select-search-full',
                'id'    => 'dubai_location_id',
            ],
            'wrapper'    => [
                'class' => 'form-group col-md-6',
            ],
            'choices'    => $communities,
            'selected'   => old('dubai_location_id', $this->getModel()->dubai_location_id),
        ])

        ->add('template_id', 'customSelect', [
                'label'      => 'Template',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                    'id'    => 'template_id',
                ],
                 'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'choices'    => $templates,
                'selected'   => old('template_id', $this->getModel()->template_id),
        ])
            ->add('rowClose1', 'html', [
                'html' => '</div>',
            ])
      





        //  // NEW ROW: Site Type + Community dropdown
        // ->add('rowOpen1b', 'html', [
        //     'html' => '<div class="row">',
        // ])
     
       
        // ->add('rowClose1b', 'html', [
        //     'html' => '</div>',
        // ])







        ->add('rowOpen2', 'html', [
                'html' => '<div class="row">',
        ])
        ->add('site_url', 'customSelect', [
                'label'      => 'Site Url',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                  'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'choices'    => $domains,
                 'selected'   => old('site_url', $this->getModel()->site_url),
        ])


        ->add('heading', 'text', [
                'label'      => 'Heading',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'      => trans('Heading'),
                    'class'            => 'form-control ',
                ],
                  'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'value'      => old('heading', $this->getModel()->heading),
        ])
            ->add('rowClose2', 'html', [
                'html' => '</div>',
            ])







        ->add('rowOpen3', 'html', [
                'html' => '<div class="row">',
        ])
        ->add('sub_title', 'text', [
                'label'      => 'Sub Title',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'      => trans('Sub Title'),
                    'class'            => 'form-control ',
                ],
                    'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'value'      => old('sub_title', $this->getModel()->sub_title),
        ])



        ->add('whatsapp_number', 'text', [
            'label'      => 'WhatsApp',
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => 'WhatsApp',
                'data-counter' => 120,
            ],
                'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                  'value'      => old('whatsapp_number', $this->getModel()->whatsapp_number),
        ])
             ->add('rowClose3', 'html', [
                'html' => '</div>',
            ])




            
        ->add('rowOpen4', 'html', [
                'html' => '<div class="row">',
        ])


      



        ->add('email', 'text', [
             'label'      => trans('core/acl::users.email'),
             'label_attr' => ['class' => 'control-label required'],
             'attr'       => [
                 'placeholder'  => trans('core/acl::users.email_placeholder'),
                 'data-counter' => 120,
             ],
              'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                 'value'      => old('email', $this->getModel()->email),
         ])


        ->add('phone_number', 'text', [
            'label'      => 'Phone',
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => 'Phone',
                'data-counter' => 120,
            ],
               'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                  'value'      => old('phone_number', $this->getModel()->phone_number),
        ])


          ->add('rowClose4', 'html', [
                'html' => '</div>',
            ])






        ->add('rowOpen5', 'html', [
                'html' => '<div class="row">',
        ])


        ->add('logo_type', 'customSelect', [
            'label'      => trans('Logo Type'),
            'label_attr' => ['class' => 'control-label required'],
            'wrapper'    => [
                'class' => 'form-group col-md-6',
            ],
            'attr'       => [
                'class' => 'form-control select-full',
            ],
            'choices'    => $logoTypes,
             'selected'   => old('logo_type', $this->getModel()->logo_type),
        ])



        ->add('logo_text', 'text', [
            'label'      => 'Logo Text',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Logo Text',
                'data-counter' => 120,
            ],
               'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                 'value'      => old('logo_text', $this->getModel()->logo_text),
        ])



  
       ->add('rowClose5', 'html', [
                'html' => '</div>',
            ])



        ->addMetaBoxes([
            'logo_image'    => [
                'title'    => 'Logo Image',
                'content'  => view('plugins/real-estate::partials.form-project-site-logo-image',
                    ['object' => $this->getModel(), 'logo_image' => old('logo_image', $this->getModel()->logo_image)])->render(),
                'priority' => 1,
                
            ],
        ])   


        ->add('rowOpen6', 'html', [
                'html' => '<div class="row">',
        ])

        ->add('launch_date', 'date', [
            'label'      => trans('Launch Date'),
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => trans('Launch Date'),
                'data-counter' => 120,
            ],
               'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
            // 'default_value' => \Carbon\Carbon::today()->format('Y-m-d'), // ✅ Set today's date
              'value'      => old('launch_date', $this->getModel()->launch_date ?: \Carbon\Carbon::today()->format('Y-m-d')),
        ])

        ->add('end_date', 'date', [
            'label'      => trans('End Date'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('End Date'),
                'data-counter' => 120,
            ],
               'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                   'value'      => old('end_date', $this->getModel()->end_date),
        ])


           ->add('rowClose6', 'html', [
                'html' => '</div>',
            ])



        // ->add('secondary_title', 'text', [
        //     'label'      => 'Secondary Title',
        //     'label_attr' => ['class' => 'control-label'],
        //     'attr'       => [
        //         'placeholder'  => 'Secondary Title',
        //         'data-counter' => 120,
        //     ],
        //      'value'      => old('secondary_title', $this->getModel()->secondary_title),
             
        // ])

        ->add('secondary_title_group', 'html', [
            'html' => $this->getSecondaryTitleField(),
        ])




        // ->add('secondary_description', 'editor', [
        //         'label'      => trans('Secondary Description'),
        //         'label_attr' => ['class' => 'control-label'],
        //         'attr'       => [
        //             'rows' => 4,
        //         ],
        //         'value'      => old('secondary_description', $this->getModel()->secondary_description),
        // ])


         // Replace the secondary_description field with:
        ->add('secondary_description_group', 'html', [
            'html' => $this->getSecondaryDescriptionField(),
        ])

        ->addMetaBoxes([
            'secondary_image_one'    => [
                'title'    => 'Secondary Image One',
                'content'  => view('plugins/real-estate::partials.form-project-site-secondary-image-one',
                     ['object' => $this->getModel(), 'secondary_image_one' => old('secondary_image_one', $this->getModel()->secondary_image_one)])->render(),
                'priority' => 1,
                
            ],
        ])  
        
        ->addMetaBoxes([
            'secondary_image_two'    => [
                'title'    => 'Secondary Image Two',
                'content'  => view('plugins/real-estate::partials.form-project-site-secondary-image-two',
                  ['object' => $this->getModel(), 'secondary_image_two' => old('secondary_image_two', $this->getModel()->secondary_image_two)])->render(),
                'priority' => 1,
                
            ],
        ])  



        ->addMetaBoxes([
            'secondary_image_three'    => [
                'title'    => 'Secondary Image Three',
                'content'  => view('plugins/real-estate::partials.form-project-site-secondary-image-three',
                    ['object' => $this->getModel(), 'secondary_image_three' => old('secondary_image_three', $this->getModel()->secondary_image_three)])->render(),
                'priority' => 1,
                
            ],
        ])  




        ->addMetaBoxes([
            'secondary_image_four'    => [
                'title'    => 'Secondary Image Four',
                'content'  => view('plugins/real-estate::partials.form-project-site-secondary-image-four',
                    ['object' => $this->getModel(), 'secondary_image_four' => old('secondary_image_four', $this->getModel()->secondary_image_four)])->render(),
                'priority' => 1,
                
            ],
        ])  



        ->addMetaBoxes([
            'secondary_bullet_points'    => [
                'title'    => 'Secondary Bullet Points',
                'content'  => view('plugins/real-estate::partials.project-site-secondary-bullet-points',
                    ['object' => $this->getModel(), 'secondary_bullet_points' => old('secondary_bullet_points', $this->getModel()->secondary_bullet_points)])->render(),
                'priority' => 0,
            ]
        ])




    




        // ->add('amenities_title', 'text', [
        //     'label'      => 'Amenities Title',
        //     'label_attr' => ['class' => 'control-label'],
        //     'attr'       => [
        //         'placeholder'  => 'Amenities Title',
        //         'data-counter' => 120,
        //     ],
        //      'value'      => old('amenities_title', $this->getModel()->amenities_title),
             
        // ])


        ->add('amenities_title_group', 'html', [
            'html' => $this->getAmenityTitleField(),
        ])




        // ->add('amenities_description', 'editor', [
        //         'label'      => trans('Amenities Description'),
        //         'label_attr' => ['class' => 'control-label'],
        //         'attr'       => [
        //             'rows' => 4,
        //         ],
        //            'value'      => old('amenities_description', $this->getModel()->amenities_description),
        // ])



          ->add('amenities_description_group', 'html', [
            'html' => $this->getAmenityDescriptionField(),
        ])




        ->addMetaBoxes([
            'amenities'    => [
                'title'    => 'Amenities',
                'content'  => view('plugins/real-estate::partials.project-site-amenities',
                    ['object' => $this->getModel(), 'amenities' => old('amenities', $this->getModel()->amenities)])->render(),
                'priority' => 0,
            ]
        ])



           ->add('community_features_title', 'text', [
            'label'      => 'Community Features Title',
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => 'Community Features Title',
                'data-counter' => 120,
            ],
              'value'      => old('community_features_title', $this->getModel()->community_features_title),
             
        ])



        ->add('community_features_description', 'editor', [
                'label'      => trans('Community Features Description'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
                  'value'      => old('community_features_description', $this->getModel()->community_features_description),
        ])



        ->addMetaBoxes([
            'community_features'    => [
                'title'    => 'Community Features',
                'content'  => view('plugins/real-estate::partials.project-site-community-features',
                    ['object' => $this->getModel(), 'community_features' => old('community_features', $this->getModel()->community_features)])->render(),
                'priority' => 0,
            ]
        ])



        ->addMetaBoxes([
            'community_feature_banner_image'    => [
                'title'    => 'Community Feature Banner Image',
                'content'  => view('plugins/real-estate::partials.form-project-site-community-feature-banner-image',
                    ['object' => $this->getModel(), 'community_feature_banner_image' => old('community_feature_banner_image', $this->getModel()->community_feature_banner_image)])->render(),
                'priority' => 1,
                
            ],
        ])   







        // ->add('tertiary_title', 'text', [
        //     'label'      => 'Tertiary Title',
        //     'label_attr' => ['class' => 'control-label'],
        //     'attr'       => [
        //         'placeholder'  => 'Tertiary Title',
        //         'data-counter' => 120,
        //     ],
        //      'value'      => old('tertiary_title', $this->getModel()->tertiary_title),
            
             
        // ])



        // ->add('tertiary_description', 'editor', [
        //         'label'      => trans('Tertiary Description'),
        //         'label_attr' => ['class' => 'control-label'],
        //         'attr'       => [
        //             'rows' => 4,
        //         ],
        //           'value'      => old('tertiary_description', $this->getModel()->tertiary_description),
        // ])


          ->add('tertiary_title_group', 'html', [
            'html' => $this->getTertiaryTitleField(),
        ])



          ->add('tertiary_description_group', 'html', [
            'html' => $this->getTertiaryDescriptionField(),
        ])




        ->addMetaBoxes([
            'tertiary_bullet_points'    => [
                'title'    => 'Tertiary Bullet Points',
                'content'  => view('plugins/real-estate::partials.project-site-tertiary-bullet-points',
                    ['object' => $this->getModel(), 'tertiary_bullet_points' => old('tertiary_bullet_points', $this->getModel()->tertiary_bullet_points)])->render(),
                'priority' => 0,
            ]
        ])




        ->addMetaBoxes([
            'tertiary_banner_image'    => [
                'title'    => 'Tertiary Banner Image',
                'content'  => view('plugins/real-estate::partials.form-project-site-tertiary-banner-image',
                    ['object' => $this->getModel(), 'tertiary_banner_image' => old('tertiary_banner_image', $this->getModel()->tertiary_banner_image)])->render(),
                'priority' => 1,
                
            ],
        ])   










        
        ->add('quarternary_title', 'text', [
            'label'      => 'Quarternary Title',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Quarternary Title',
                'data-counter' => 120,
            ],
             
        ])



        ->add('quarternary_description', 'editor', [
                'label'      => trans('Quarternary Description'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])



        ->addMetaBoxes([
            'quarternary_bullet_points'    => [
                'title'    => 'Quarternary Bullet Points',
                'content'  => view('plugins/real-estate::partials.project-site-quarternary-bullet-points',
                    ['object' => $this->getModel()])->render(),
                'priority' => 0,
            ]
        ])




        ->addMetaBoxes([
            'quarternary_banner_image'    => [
                'title'    => 'Quarternary Banner Image',
                'content'  => view('plugins/real-estate::partials.form-project-site-quarternary-banner-image',
                    ['object' => $this->getModel()])->render(),
                'priority' => 1,
                
            ],
        ])  





        ->addMetaBoxes([
                'images'    => [
                    'title'    => trans('Slider Images'),
                    'content'  => view('plugins/real-estate::partials.form-project-site-slider-images',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ],
        ])



        ->addMetaBoxes([
            'faqs'    => [
                'title'    => 'FAQs',
                'content'  => view('plugins/real-estate::partials.project-site-faqs',
                    ['object' => $this->getModel()])->render(),
                'priority' => 0,
            ]
        ])





        ->add('footer_description', 'editor', [
                'label'      => trans('Footer Description'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])




        ->add('facebook', 'text', [
                'label'      => trans('Facebook'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])



        ->add('twitter', 'text', [
                'label'      => trans('Twitter'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])




        ->add('instagram', 'text', [
                'label'      => trans('Instagram'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])




        ->add('address', 'text', [
             'label'      => trans('Address'),
             'label_attr' => ['class' => 'control-label'],
             'attr'       => [
                 'placeholder'  => trans('Address'),
                 'data-counter' => 120,
             ],
            
         ])



        ->add('linkedin', 'text', [
                'label'      => trans('LinkedIn'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])




        ->add('footer_line', 'text', [
                'label'      => trans('Footer Line'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])






        ->addMetaBoxes([
            'header_banner_image'    => [
                'title'    => 'Header Banner Image',
                'content'  => view('plugins/real-estate::partials.form-project-site-header-banner-image',
                    ['object' => $this->getModel()])->render(),
                'priority' => 1,
                
            ],
        ])   






        ->add('video', 'url', [
                'label'      => 'Video Link',
                'label_attr' => ['class' => 'control-label'],
              
                'attr'       => [
                    'placeholder' => 'Paste Youtube Playable URL',
                ],
        ])

            




        ->add('properties_section_title', 'text', [
            'label'      => 'Properties Section Title',
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => 'Properties Section Title',
                'data-counter' => 120,
            ],
             
        ])



        ->add('properties_section_description', 'textarea', [
            'label'      => 'Properties Section Description',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'rows'        => 4,
                'placeholder' => 'Enter your properties section description here',
                'class'       => 'form-control',
                'data-counter'=> 600,
            ],
          
         
        ])


      

        ->add('location_section_title', 'text', [
            'label'      => 'Location Section Title',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Location Section Title',
                'data-counter' => 120,
            ],
             
        ])



        ->add('location_section_description', 'textarea', [
            'label'      => 'Location Section Description',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'rows'        => 4,
                'placeholder' => 'Enter your location section description here',
                'class'       => 'form-control',
                'data-counter'=> 600,
            ],     
        ])




        ->addMetaBoxes([
            'location_section_bullets'    => [
                'title'    => 'Location Section Bullet Points',
                'content'  => view('plugins/real-estate::partials.project-site-location-section-bullet-points',
                    ['object' => $this->getModel()])->render(),
                'priority' => 0,
            ]
        ])



        ->add('after_scripts', 'html', [
            'html' => $this->getScripts(),
        ])

            ->setBreakFieldPoint('status');
        }



            protected function getSecondaryTitleField(): string
        {
            $value = old('secondary_title', $this->getModel()->secondary_title);
            $projects = Project::where('status', 'selling')
                ->whereNotNull('content')
                ->pluck('name', 'id')
                ->toArray();

            return view('plugins/real-estate::partials.form-project-site-secondary-title', [
                'value' => $value,
                'projects' => $projects,
            ])->render();
        }


              protected function getSecondaryDescriptionField(): string
        {
            $value = old('secondary_description', $this->getModel()->secondary_description);
            return view('plugins/real-estate::partials.form-project-site-secondary-description', [
                'value' => $value,
            ])->render();
        }




              protected function getAmenityTitleField(): string
        {
            $value = old('amenities_title', $this->getModel()->amenities_title);

            return view('plugins/real-estate::partials.form-project-site-amenities-title', [
                'value' => $value,
            ])->render();
        }



               protected function getAmenityDescriptionField(): string
        {
            $value = old('amenities_description', $this->getModel()->amenities_description);
            return view('plugins/real-estate::partials.form-project-site-amenities-description', [
                'value' => $value,
            ])->render();
        }






               protected function getTertiaryTitleField(): string
        {
            $value = old('tertiary_title', $this->getModel()->tertiary_title);

            return view('plugins/real-estate::partials.form-project-site-tertiary-title', [
                'value' => $value,
            ])->render();
        }



               protected function getTertiaryDescriptionField(): string
        {
            $value = old('tertiary_description', $this->getModel()->tertiary_description);
            return view('plugins/real-estate::partials.form-project-site-tertiary-description', [
                'value' => $value,
            ])->render();
        }





   protected function getScripts(): string
    {
        $url = route('project-sites.generate-content');
        
        return '
        <script>
            $(document).ready(function() {
                // For secondary title
                $("#generate_secondary_title").click(function() {
                    generateContent("secondary_title");
                });

                // For secondary description
                $("#generate_secondary_description").click(function() {
                    generateContent("secondary_description");
                });


                // For amenities title
                $("#generate_amenities_title").click(function() {
                    generateContent("amenities_title");
                });


                  // For amenities description
                $("#generate_amenities_description").click(function() {
                    generateContent("amenities_description");
                });


                 // For tertiary title
                $("#generate_tertiary_title").click(function() {
                    generateContent("tertiary_title");
                });


                  // For tertiary description
                $("#generate_tertiary_description").click(function() {
                    generateContent("tertiary_description");
                });




                function generateContent(field) {
                    const projectId = $("#project_id").val();
                    const dubaiLocationId = $("#dubai_location_id").val(); // ensure this exists in your view if you want to use it
                    if (!projectId && !dubaiLocationId) {
                        alert("Please select a project or Community first");
                        return;
                    }

                    const button = $("#generate_" + field);
                    const originalText = button.html();
                    
                    button.html(\'<i class="fa fa-spinner fa-spin"></i> Generating...\');
                    button.prop("disabled", true);

                    // Build payload: prefer project_id when present
                    const data = {
                        field: field,
                        _token: $("meta[name=\'csrf-token\']").attr("content")
                    };
                    if (projectId) {
                        data.project_id = projectId;
                    } else {
                        data.dubai_location_id = dubaiLocationId;
                    }
                    $.ajax({
                        url: "'.$url.'",
                        type: "POST",
                        data: data,
        
                        success: function(response) {
                            if (response.success && response.content) {
                                if (field === "secondary_title") {
                                    $("#secondary_title").val(response.content);
                                } else if (field === "secondary_description") {
                                    // For Botble editor (Summernote)
                                    const editor = $("#secondary_description").next().find(".note-editable");
                                    if (editor.length) {
                                        editor.html(response.content);
                                    } else {
                                        $("#secondary_description").val(response.content);
                                    }
                                }
                                else if (field === "amenities_title") {
                                    $("#amenities_title").val(response.content);
                                }
                                else if (field === "amenities_description") {
                                    // For Botble editor (Summernote)
                                    const editor = $("#amenities_description").next().find(".note-editable");
                                    if (editor.length) {
                                        editor.html(response.content);
                                    } else {
                                        $("#amenities_description").val(response.content);
                                    }
                                }
                                else if (field === "tertiary_title") {
                                    $("#tertiary_title").val(response.content);
                                }
                                else if (field === "tertiary_description") {
                                    // For Botble editor (Summernote)
                                    const editor = $("#tertiary_description").next().find(".note-editable");
                                    if (editor.length) {
                                        editor.html(response.content);
                                    } else {
                                        $("#tertiary_description").val(response.content);
                                    }
                                }
                            } else {
                                alert("Error: " + (response.message || "Failed to generate content"));
                            }
                        },
                        error: function(xhr) {
                            alert("Error: " + xhr.statusText);
                        },
                        complete: function() {
                            button.html(originalText);
                            button.prop("disabled", false);
                        }
                    });
                }


           
                
            });
        </script>
        ';
    }

//   protected function getScripts(): string
// {
//             $url = route('project-sites.generate-content');
            
//             return '
//             <script>
//                 $(document).ready(function() {
//                     $("#generate_secondary_title").click(function() {
//                         const projectId = $("#project_id").val();
//                         if (!projectId) {
//                             alert("Please select a project first");
//                             return;
//                         }
        
//                         const button = $(this);
//                         const originalText = button.html();
                        
//                         button.html(\'<i class="fa fa-spinner fa-spin"></i> Generating...\');
//                         button.prop("disabled", true);
        
//                         $.ajax({
//                             url: "'.$url.'",
//                             type: "POST",
//                             data: {
//                                 project_id: projectId,
//                                 field: "secondary_title",
//                                 _token: $("meta[name=\'csrf-token\']").attr("content")
//                             },
//                             success: function(response) {
//                                 if (response.success && response.content) {
//                                     $("#secondary_title").val(response.content);
//                                 } else {
//                                     alert("Error: " + (response.message || "Failed to generate content"));
//                                 }
//                             },
//                             error: function(xhr) {
//                                 alert("Error: " + xhr.statusText);
//                             },
//                             complete: function() {
//                                 button.html(originalText);
//                                 button.prop("disabled", false);
//                             }
//                         });
//                     });
//                 });
//             </script>
//             ';
// }

    }
