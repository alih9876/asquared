<?php

namespace Botble\RealEstate\Forms;
use Assets;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\RealEstate\Http\Requests\InvestorRequest;
use Botble\RealEstate\Models\Investor;
use Throwable;

class InvestorForm extends FormAbstract
{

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
                $slug = $model->slug ?: "investor-{$model->id}";
                $baseUrl = env('FRONTEND_LINK_DEVELOPER');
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
            ->setupModel(new Investor)
            ->setValidatorClass(InvestorRequest::class)
            ->withCustomFields()
            ->add('name', 'text', [
                'label'      => trans('core/base::forms.name'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => trans('core/base::forms.name_placeholder'),
                    'data-counter' => 120,
                ],
            ])
          
             // Inject the permalink (only visible when editing)
            ->add('frontend', 'html', [
                'html' => $permalinkHtml,
            ])

            ->add('seo_title', 'text', [
                'label'      => trans('SEO Title'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => trans('SEO Title'),
                    'data-counter' => 120,
                ],
            ])
            ->add('seo_description', 'textarea', [
                'label'      => trans('SEO Description'),
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => trans('SEO Description'),
                    'data-counter' => 1000,
                ],
            ])
            ->add('description', 'editor', [
                'label'      => trans('core/base::forms.content'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'rows' => 4,
                ],
            ])
             ->addMetaBoxes([
                'developer_logo'    => [
                    'title'    => 'Developer Logo',
                    'content'  => view('plugins/real-estate::partials.form-developer-image',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 1,
                ],
            ])
            ->addMetaBoxes([
                'banner_image'    => [
                    'title'    => 'Developer Banner Image',
                    'content'  => view('plugins/real-estate::partials.form-banner-image',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 1,
                ],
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
