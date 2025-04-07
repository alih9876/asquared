<?php

use Botble\Theme\Theme;

return [

    /*
    |--------------------------------------------------------------------------
    | Inherit from another theme
    |--------------------------------------------------------------------------
    |
    | Set up inherit from another if the file is not exists,
    | this is work with "layouts", "partials" and "views"
    |
    | [Notice] assets cannot inherit.
    |
    */

    'inherit' => null, //default

    /*
    |--------------------------------------------------------------------------
    | Listener from events
    |--------------------------------------------------------------------------
    |
    | You can hook a theme when event fired on activities
    | this is cool feature to set up a title, meta, default styles and scripts.
    |
    | [Notice] these event can be override by package config.
    |
    */

    'events' => [

        // Before event inherit from package config and the theme that call before,
        // you can use this event to set meta, breadcrumb template or anything
        // you want inheriting.
        'before' => function ($theme) {
            // You can remove this line anytime.
        },

        // Listen on event before render a theme,
        // this event should call to assign some assets,
        // breadcrumb template.
        'beforeRenderTheme' => function (Theme $theme) {
            // You may use this event to set up your assets.
            $theme->asset()->usePath()->add('bootstrap-css', 'libraries/bootstrap/bootstrap.min.v4.css');
            $theme->asset()->usePath()->add('fontawesome-css', 'libraries/fontawesome/css/all.min.css');
            $theme->asset()->usePath()->add('owl-carousel-css', 'libraries/owl-carousel/owl.carousel.min.css');
            $theme->asset()->usePath()->add('owl-carousel-theme-css', 'libraries/owl-carousel/owl.theme.default.css');
            $theme->asset()->usePath()->add('style-css', 'css/style.css');
            $theme->asset()->usePath()->add('c-style-css', 'css/c-style.css');
            $theme->asset()->usePath()->add('lb-style-css', 'css/simpleLightbox.min.css');
            $theme->asset()->usePath()->add(
                'working-copy-css',
                'scss/working-copy.css'
            );

            $theme->asset()->usePath()->add('theme-style-css', 'css/css/style.css');

            $theme->asset()->container('header')->usePath()->add('jquery', 'libraries/jquery.min.js');
            $theme->asset()->container('header')->add('magnific-css', 'https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css');
            // https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css
            $theme->asset()->container('header')->usePath()->add('zoomer-js', 'js/jquery.picZoomer.js'); 
            // $theme->asset()->container('header')->usePath()->add('jquery', 'libraries/jquery.min.js');
            $theme->asset()->container('footer')->usePath()->add('popper-js', 'libraries/bootstrap/popper.min.js');
            $theme->asset()->container('footer')->usePath()->add('bootstrap-js', 'libraries/bootstrap/bootstrap.min.js');
            $theme->asset()->container('footer')->usePath()->add('owl-carousel-js', 'libraries/owl-carousel/owl.carousel.min.js');


            $theme->asset()->container('header')->usePath()->add('zoomer-css', 'css/jquery-picZoomer.css'); 
            $theme->asset()->container('header')->usePath()->add('zoomerre-css', 'css/reset.css'); 
            // https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js 
            $theme->asset()->container('footer')->add('magnific-js', 'https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js ');
            $theme->asset()->container('footer')->usePath()->add('app-js', 'js/app.js');
            $theme->asset()->container('header')->usePath()->add('custom-js', 'js/custom.js');
            $theme->asset()->container('footer')->usePath()->add('lazy-js', 'js/jquery.lazy.js');
            // $theme->asset()->container('header')->usePath()->add('custom-js', 'js/jquery.lazy.js');
            $theme->asset()->container('footer')->usePath()->add('custom-jsb', 'js/date_scripts.js');
            $theme->asset()->container('footer')->usePath()->add('lb-js', 'js/simpleLightbox.min.js');
            $theme->asset()->container('footer')->usePath()->add('components-js', 'js/components.js');
            

            if (function_exists('shortcode')) {
                $theme->composer(['index', 'page', 'post'], function (\Botble\Shortcode\View\View $view) {
                    $view->withShortcodes();
                });
            }
        },

        // Listen on event before render a layout,
        // this should call to assign style, script for a layout.
        'beforeRenderLayout' => [

            'default' => function ($theme) {
                // $theme->asset()->usePath()->add('ipad', 'css/layouts/ipad.css');
            }
        ],
//        'recaptcha' => [
//            'key' => env('6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI'),
//            'secret' => env('6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe'),
//        ],
    ]
];
