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
      
     
        ->add('project_id', 'customSelect', [
                'label'      => 'Project',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => $projects,
        ])


        ->add('template_id', 'customSelect', [
                'label'      => 'Template',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => $templates,
        ])

      

        ->add('site_url', 'customSelect', [
                'label'      => 'Site Url',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'class' => 'form-control select-search-full',
                ],
                'choices'    => $domains,
        ])


        ->add('launch_date', 'date', [
            'label'      => trans('Launch Date'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('Launch Date'),
                'data-counter' => 120,
            ],
        ])

        ->add('end_date', 'date', [
            'label'      => trans('End Date'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('End Date'),
                'data-counter' => 120,
            ],
        ])


            ->setBreakFieldPoint('status');
        }
    }
