<?php

namespace Botble\RealEstate\Forms;
use Assets;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\RealEstate\Http\Requests\TestimonialRequest;
use Botble\RealEstate\Models\Testimonial;
use Botble\RealEstate\Repositories\Interfaces\TestimonialInterface;
use Throwable;

class TestimonialForm extends FormAbstract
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

        
        $this
        ->setupModel(new Testimonial)
        ->setValidatorClass(TestimonialRequest::class)
        ->withCustomFields()
        ->add('name', 'text', [
            'label'      => trans('core/base::forms.name'),
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'placeholder'  => trans('core/base::forms.name_placeholder'),
                'data-counter' => 120,
            ],
        ])
        ->addMetaBoxes([
                'picture'    => [
                    'title'    => 'Picture',
                    'content'  => view('plugins/real-estate::partials.form-reviewer-image',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ],
            ]) 
        ->add('review', 'text', [
            'label'      => 'Review Text',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'review text',
                'data-counter' => 1000,
            ],
        ])
        ->add('review_date', 'date', [
            'label'      => 'Review Text',
            'label_attr' => ['class' => 'control-label'],
            'attr'       => [
                'placeholder'  => 'review text',
            ],
        ])
        ->add('rating', 'customSelect', [
                'label'      => 'Rating',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'class' => 'form-control select-full',
                ],
                'choices'    => array('1'=>1,'2'=>2,'3'=>3,'4'=>4,'5'=>5),
            ])
        
        ->setBreakFieldPoint('rating');
    }
}
