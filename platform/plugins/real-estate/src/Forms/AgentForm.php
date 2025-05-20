<?php

namespace Botble\RealEstate\Forms;
use Assets;
use Botble\Base\Forms\FormAbstract;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\RealEstate\Http\Requests\AgentRequest;
use Botble\RealEstate\Models\Agent;
use Throwable;

class AgentForm extends FormAbstract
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
            ->setupModel(new Agent)
            ->setValidatorClass(AgentRequest::class)
            ->withCustomFields()
            ->add('name', 'text', [
                'label'      => trans('core/base::forms.name'),
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => trans('core/base::forms.name_placeholder'),
                    'data-counter' => 120,
                ],
            ])
            ->add('username', 'text', [
                'label'      => 'Username',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => 'Username',
                    'data-counter' => 120,
                ],
            ])->add('password', 'password', [
                'label'      => 'Password',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => 'Password',
                    'data-counter' => 120,
                ],
            ])
            ->add('phone', 'text', [
                'label'      => 'Phone',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => 'Phone',
                    'data-counter' => 120,
                ],
            ])
            ->add('rera_permit', 'text', [
                'label'      => 'Rera Permit No.',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => 'Rera permit number of agent',
                    'data-counter' => 120,
                ],
            ])
            ->add('group', 'text', [
                'label'      => 'Group',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => 'Group',
                    'data-counter' => 120,
                ],
            ])
            ->add('email', 'text', [
                'label'      => 'Email',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => 'Email',
                    'data-counter' => 120,
                ],
            ])
            ->add('title', 'text', [
                'label'      => 'Title',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'placeholder'  => 'Title',
                    'data-counter' => 120,
                ],
            ])
            ->add('about_me', 'editor', [
                'label'      => 'About',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'rows' => 4,
                ],
            ])
            ->add('company', 'text', [
                'label'      => 'Company',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'Company',
                    'data-counter' => 120,
                ],
            ])
            ->add('sort_order', 'text', [
                'label'      => 'Sort Order',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'Sort Order',
                    'data-counter' => 120,
                ],
            ])
            ->add('linkedin', 'text', [
                'label'      => 'Linkedin Profile',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'Linkedin Profile',
                    'data-counter' => 120,
                ],
            ])->add('facebook', 'text', [
                'label'      => 'Facebook Profile',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'Facebook Profile',
                    'data-counter' => 120,
                ],
            ])->add('youtube', 'text', [
                'label'      => 'YoutTube Profile',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'YoutTub Profile',
                    'data-counter' => 120,
                ],
            ])->add('instagram', 'text', [
                'label'      => 'Instagram Profile',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'Instagram Profile',
                    'data-counter' => 120,
                ],
            ])
            ->add('twitter', 'text', [
                'label'      => 'Twitter Profile',
                'label_attr' => ['class' => 'control-label '],
                'attr'       => [
                    'placeholder'  => 'Twitter Profile',
                    'data-counter' => 120,
                ],
            ])
             ->addMetaBoxes([
                'profile_image'    => [
                    'title'    => 'Profile Picture',
                    'content'  => view('plugins/real-estate::partials.form-agent-profile-image',
                        ['object' => $this->getModel()])->render(),
                    'priority' => 0,
                ],
            ])            
            ->add('featured_video1', 'text', [
                'label'      => 'Featured Video 1',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => 'Featured Video 1 link',
                    'data-counter' => 120,
                ],
            ])
            ->add('featured_video2', 'text', [
                'label'      => 'Featured Video 2',
                'label_attr' => ['class' => 'control-label'],
                'attr'       => [
                    'placeholder'  => 'Featured Video 2 link',
                    'data-counter' => 120,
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
            ->add('abdullah_team', 'customSelect', [
                'label'      => 'Abdullah Team',
                'label_attr' => ['class' => 'control-label required'],
                'attr'       => [
                    'class' => 'form-control select-full',
                ],
                'choices'    => ['0'=>'Springfield Regular', '1'=>'Abdullah Team'],
            ])
            ->setBreakFieldPoint('status');
    }
}
