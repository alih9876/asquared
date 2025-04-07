<?php

namespace Botble\CookieConsent\Providers;

use Botble\Base\Traits\LoadAndPublishDataTrait;
use Cookie;
use Illuminate\Contracts\View\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Throwable;

class CookieConsentServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot()
    {
        $this->setNamespace('plugins/cookie-consent')
            ->loadAndPublishConfigurations(['general'])
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->publishAssets();

        $this->app->resolving(EncryptCookies::class, function (EncryptCookies $encryptCookies) {
            $encryptCookies->disableFor(config('plugins.cookie-consent.general.cookie_name'));
        });

        $this->app['view']->composer('plugins/cookie-consent::index', function (View $view) {
            $cookieConsentConfig = config('plugins.cookie-consent.general');

            $alreadyConsentedWithCookies = Cookie::has($cookieConsentConfig['cookie_name']);

            $view->with(compact('alreadyConsentedWithCookies', 'cookieConsentConfig'));
        });

        if (defined('THEME_FRONT_HEADER') && setting('cookie_consent_enable', true)) {
            add_filter(THEME_FRONT_HEADER, [$this, 'registerCookieConsent'], 1346);
        }

        add_filter(BASE_FILTER_AFTER_SETTING_CONTENT, [$this, 'addSettings'], 37, 1);

        theme_option()
            ->setSection([
                'title'      => __('Cookie Consent'),
                'desc'       => __('Cookie consent settings'),
                'id'         => 'opt-text-subsection-cookie-consent',
                'subsection' => true,
                'icon'       => 'fas fa-cookie-bite',
                'priority'   => 9999,
                'fields'     => [
                    [
                        'id'         => 'cookie_consent_message',
                        'type'       => 'text',
                        'label'      => __('Message'),
                        'attributes' => [
                            'name'    => 'cookie_consent_message',
                            'value'   => 'We use cookies to make sure you get the best experience on our website. Pease read our <a href="">cookie policy</a> and <a href="">privacy policy</a>',
                            'options' => [
                                'class'        => 'form-control',
                                'placeholder'  => __('Message'),
                                'data-counter' => 400,
                            ],
                        ],
                    ],

                    [
                        'id'         => 'cookie_consent_button_text',
                        'type'       => 'text',
                        'label'      => __('Button text'),
                        'attributes' => [
                            'name'    => 'cookie_consent_button_text',
                            'value'   => 'Accept',
                            'options' => [
                                'class'        => 'form-control',
                                'placeholder'  => __('Button text'),
                                'data-counter' => 120,
                            ],
                        ],
                    ],
                ],
            ]);
    }

    /**
     * @param string $html
     * @return string
     * @throws \Throwable
     */
    public function registerCookieConsent($html): string
    {
        return $html . view('plugins/cookie-consent::index')->render();
    }

    /**
     * @param null $data
     * @return string
     * @throws Throwable
     */
    public function addSettings($data = null): string
    {
        return $data . view('plugins/cookie-consent::settings')->render();
    }
}
