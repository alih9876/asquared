<?php

namespace Botble\RealEstate\Forms;
use Assets;
use Botble\Base\Forms\FormAbstract;
use Botble\RealEstate\Http\Requests\FeatureRequest;
use Botble\RealEstate\Models\Feature;
use Throwable;

class FeatureForm extends FormAbstract
{

    /**
     * @return mixed|void
     * @throws Throwable
     */
    public function buildForm()
    {

        Assets::addStyles(['datetimepicker'])
            ->addScripts(['input-mask'])
            ->addScriptsDirectly('vendor/core/plugins/real-estate/js/real-estate.js')
            ->addStylesDirectly('vendor/core/plugins/real-estate/css/real-estate.css');

        $p_types = array('rent' => 'Rent', 'buy' => 'Buy', 'commercial-rent' => 'Commercial Rent', 'commercial-buy' => 'Commercial Buy');
        $selectedPts = [];
        if ($this->getModel()) {
            // $selectedPts = $this->getModel()->p_type;
            $selectedPts = $this->getModel()->p_type;
            if($selectedPts || $selectedPts == null){
                $selectedPts = [];
            }
            /*if(!empty($p_type)){
                $selectedPts = json_decode($p_type);
                // $selectedPts = explode(",", $p_type);
            }*/
        }


        $this
            ->setupModel(new Feature)
            ->setValidatorClass(FeatureRequest::class)
            ->withCustomFields()
            ->add('name', 'text', [
                'label'      => trans('plugins/real-estate::feature.form.name'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => trans('plugins/real-estate::feature.form.name'),
                    'data-counter' => 120,
                ],
            ])
            ->add('short_code', 'text', [
                'label'      => 'Short Code',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => 'Two Letter Short Code for XML Feed',
                    'data-counter' => 120,
                ],
            ])
            
            ->addMetaBoxes([
                'profile_image'    => [
                    'title'    => 'Icon',
                    'content'  => view('plugins/real-estate::partials.form-amenity-icon',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ],
            ]) 
                ->addMetaBoxes([
            'p_type' => [
                'title'    => 'Property  Type',
                'content'  => view('plugins/real-estate::partials.form-p-types',
                    compact('selectedPts', 'p_types'))->render(),
                'priority' => 2,
            ],
        ])

            ;
    }
}
