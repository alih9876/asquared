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
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Throwable;

class DubaiLocationForm extends FormAbstract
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


           if ($this->getModel() && $this->getModel()->id) {
            $model = $this->getModel();
            if($model->slug == null){
                 $permalinkHtml = '
                    <div class="form-group">
                        <label class="control-label">Permalink:</label>
                        <div style="display: flex; gap: 10px; align-items: center; margin: 8px 0;">
                            No Slug Available For Link
                        </div>
                    </div>';
            }
            else{
                $slug = $model->slug ?: "dubai_locations-{$model->id}";
                $baseUrl = env('FRONTEND_LINK_LOCATION');
                $url = "{$baseUrl}{$slug->key}";

                $permalinkHtml = '
                    <div class="form-group">
                        <label class="control-label">Permalink:</label>
                        <div style="display: flex; gap: 10px; align-items: center; margin: 8px 0;">
                            <a href="' . e($url) . '" target="_blank" class="text-primary" style="font-size: 14px;">
                                ' . e($url) . '
                            </a>

                        </div>
                    </div>';
            }
          
        }
        else{
            $permalinkHtml = '';
        }


        $this
        ->setupModel(new DubaiLocations)
        ->setValidatorClass(DubaiLocationRequest::class)
        ->withCustomFields()
        ->addCustomField('location', LocationField::class)
        ->add('city', 'text', [
            'label'      => trans('City'),
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => trans('City'),
                'data-counter' => 120,
            ],
        ])

           // Inject the permalink (only visible when editing)
            ->add('frontend', 'html', [
                'html' => $permalinkHtml,
            ])
            
        ->add('community', 'text', [
            'label'      => trans('Community'),
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => trans('Community'),
                'data-counter' => 120,
            ],
        ])
        ->add('is_featured', 'onOff', [
            'label'         => trans('core/base::forms.is_featured'),
            'label_attr'    => ['class' => 'control-label'],
            'default_value' => false,
        ])


        ->add('content', 'editor', [
            'label'      => trans('core/base::forms.content'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'rows' => 4,
            ],
        ])

      

        ->add('subcommunity', 'text', [
            'label'      => trans('Sub Community'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('Sub Community'),
                'data-counter' => 120,
            ],
        ])


        ->add('property', 'text', [
            'label'      => trans('Property'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('Property'),
                'data-counter' => 120,
            ],
        ])

        ->add('location', 'location', [
            'label'      => trans('plugins/real-estate::project.form.location'),
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => trans('plugins/real-estate::project.form.location'),
                'data-counter' => 300,
            ],
        ])


        ->addMetaBoxes([
            'banner_image'    => [
                'title'    => 'Banner Image',
                'content'  => view('plugins/real-estate::partials.form-dubai-location-banner',
                    ['object' => $this->getModel()])->render(),
                'priority' => 0,
            ]
        ])



            ->setBreakFieldPoint('status');
        }
    }
