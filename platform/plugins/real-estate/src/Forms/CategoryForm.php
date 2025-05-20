<?php

namespace Botble\RealEstate\Forms;

use Botble\Base\Forms\FormAbstract;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\RealEstate\Http\Requests\CategoryRequest;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Repositories\Interfaces\CategoryInterface;
use Throwable;

class CategoryForm extends FormAbstract
{

    /**
     * @return mixed|void
     * @throws Throwable
     */
    public function buildForm()
    {

        $p_types = array('rent' => 'Rent', 'buy' => 'Buy', 'commercial-rent' => 'Commercial Rent', 'commercial-buy' => 'Commercial Buy');
        $selectedPts = [];
        if ($this->getModel()) {
            // $selectedPts = $this->getModel()->p_type;
            $selectedPts = $this->getModel()->p_type;
            if($selectedPts || $selectedPts == null){
                $selectedPts = [];
            }
            if(!empty($p_type)){
                $selectedPts = json_decode($p_type);
                $selectedPts = explode(",", $p_type);
            }
        }
        $this
        ->setupModel(new Category)
        ->setValidatorClass(CategoryRequest::class)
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
            'p_type' => [
                'title'    => 'Property  Type',
                'content'  => view('plugins/real-estate::partials.form-p-types',
                    compact('selectedPts', 'p_types'))->render(),
                'priority' => 2,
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
        ->add('order', 'number', [
            'label'         => trans('core/base::forms.order'),
            'label_attr'    => ['class' => 'control-label'],
            'attr'          => [
                'placeholder' => trans('core/base::forms.order_by_placeholder'),
            ],
            'default_value' => 0,
        ])
        ->add('is_default', 'onOff', [
            'label'         => trans('core/base::forms.is_default'),
            'label_attr'    => ['class' => 'control-label'],
            'default_value' => false,
        ])
        ->add('status', 'customSelect', [
            'label'      => trans('core/base::tables.status'),
            'label_attr' => ['class' => 'control-label required'],
            'attr'       => [
                'class' => 'form-control select-full',
            ],
            'choices'    => BaseStatusEnum::labels(),
        ])
        ->setBreakFieldPoint('status');
    }
}
