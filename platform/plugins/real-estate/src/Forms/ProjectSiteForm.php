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
         // 1) Fetch domains from Hostinger API
        $bearerToken = 'kjz8F68v0JdtKzQQPVfxyT6VhX40XhmJGzKmSQCJ12b5dcf9';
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




        $templates = \Botble\RealEstate\Models\Template::distinct()
        ->pluck('name', 'id')
        ->toArray();




        $this
        ->setupModel(new ProjectSite)
        ->setValidatorClass(ProjectSiteRequest::class)
        ->withCustomFields()
      
     
        ->add('rowOpen1', 'html', [
                'html' => '<div class="row">',
        ])
        ->add('project_id', 'customSelect', [
                'label'      => 'Project',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                 'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'choices'    => $projects,
        ])


        ->add('template_id', 'customSelect', [
                'label'      => 'Template',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                 'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'choices'    => $templates,
        ])
            ->add('rowClose1', 'html', [
                'html' => '</div>',
            ])
      









        ->add('rowOpen2', 'html', [
                'html' => '<div class="row">',
        ])
        ->add('site_url', 'customSelect', [
                'label'      => 'Site Url',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                  'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
                'choices'    => $domains,
        ])


        ->add('heading', 'text', [
                'label'      => 'Heading',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'      => trans('Heading'),
                    'class'            => 'form-control ',
                ],
                  'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
        ])
            ->add('rowClose2', 'html', [
                'html' => '</div>',
            ])







        ->add('rowOpen3', 'html', [
                'html' => '<div class="row">',
        ])
        ->add('sub_title', 'text', [
                'label'      => 'Sub Title',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'      => trans('Sub Title'),
                    'class'            => 'form-control ',
                ],
                    'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
        ])



        ->add('whatsapp_number', 'text', [
            'label'      => 'WhatsApp',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'WhatsApp',
                'data-counter' => 120,
            ],
                'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
        ])
             ->add('rowClose3', 'html', [
                'html' => '</div>',
            ])




            
        ->add('rowOpen4', 'html', [
                'html' => '<div class="row">',
        ])


        ->add('email', 'text', [
             'label'      => trans('core/acl::users.email'),
             'label_attr' => ['class' => 'control-label'],
             'attr'       => [
                 'placeholder'  => trans('core/acl::users.email_placeholder'),
                 'data-counter' => 120,
             ],
              'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
         ])


        ->add('phone_number', 'text', [
            'label'      => 'Phone',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Phone',
                'data-counter' => 120,
            ],
               'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
        ])


          ->add('rowClose4', 'html', [
                'html' => '</div>',
            ])






        ->add('rowOpen5', 'html', [
                'html' => '<div class="row">',
        ])


        ->add('logo_type', 'customSelect', [
            'label'      => trans('Logo Type'),
            'label_attr' => ['class' => 'control-label'],
            'wrapper'    => [
                'class' => 'form-group col-md-6',
            ],
            'attr'       => [
                'class' => 'form-control select-full',
            ],
            'choices'    => $logoTypes,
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
        ])



  
       ->add('rowClose5', 'html', [
                'html' => '</div>',
            ])



        ->addMetaBoxes([
            'logo_image'    => [
                'title'    => 'Logo Image',
                'content'  => view('plugins/real-estate::partials.form-project-site-logo-image',
                    ['object' => $this->getModel()])->render(),
                'priority' => 1,
                
            ],
        ])   


        ->add('rowOpen6', 'html', [
                'html' => '<div class="row">',
        ])

        ->add('launch_date', 'date', [
            'label'      => trans('Launch Date'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('Launch Date'),
                'data-counter' => 120,
            ],
               'wrapper'    => [
                'class' => 'form-group col-md-6',
                ],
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
        ])


           ->add('rowClose6', 'html', [
                'html' => '</div>',
            ])



        ->add('secondary_title', 'text', [
            'label'      => 'Secondary Title',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Secondary Title',
                'data-counter' => 120,
            ],
             
        ])



        ->add('secondary_description', 'editor', [
                'label'      => trans('Secondary Description'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'rows' => 4,
                ],
        ])



        ->addMetaBoxes([
            'secondary_bullet_points'    => [
                'title'    => 'Secondary Bullet Points',
                'content'  => view('plugins/real-estate::partials.project-site-secondary-bullet-points',
                    ['object' => $this->getModel()])->render(),
                'priority' => 0,
            ]
        ])




    




        ->add('features_title', 'text', [
            'label'      => 'Community Features Title',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Community Features Title',
                'data-counter' => 120,
            ],
             
        ])




          ->add('features_sub_title', 'text', [
            'label'      => 'Community Features Sub Title',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'Community Features Sub Title',
                'data-counter' => 120,
            ],
             
        ])






            ->setBreakFieldPoint('status');
        }
    }
