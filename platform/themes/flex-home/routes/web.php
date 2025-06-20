<?php



Route::group(['namespace' => 'Botble\Vendor\Http\Controllers', 'middleware' => 'web'], function () {
    Route::get('verify-email/{email}/{token}', 'RegisterController@confirm')->name('confirm');
    Route::post('resend-link', 'RegisterController@resendConfirmation')->name('resend_link');
});


Route::group(['namespace' => 'Theme\FlexHome\Http\Controllers', 'middleware' => 'web'], function () {

    Route::post('/register/client', 'FlexHomeController@register')->name('register-validation');





    Route::post('/login/client', 'FlexHomeController@login')->name('login');
    Route::post('/login/client', 'FlexHomeController@login')->name('do-login');

    Route::get('/client/logout', 'FlexHomeController@logout');

    Route::group(apply_filters(BASE_FILTER_GROUP_PUBLIC_ROUTE, []), function () {



        //
        Route::post('mark/fav', 'FlexHomeController@markFav')->name('mark-fav');

        //save-booking

        Route::post('save-booking', 'FlexHomeController@saveBooking')->name('save-booking');
        Route::post('save-offer', 'FlexHomeController@saveOffer')->name('save-offer');
        Route::post('fetchDetails', 'FlexHomeController@fetchDetails')->name('fetchDetails');

        //remove,favourite
        Route::post('mark-fav/remove', 'FlexHomeController@removeFav')->name('remove-fav');

        Route::get('projects', 'FlexHomeController@getProjects')->name('public.projects');
        Route::post('projects', 'FlexHomeController@getProjects');
        Route::get('sfre', 'FlexHomeController@get_projects')->name('public.get_projects');
        Route::get('projects/{slug}', 'FlexHomeController@getProject')->name('public.project');
        Route::get('projects/city/{slug?}', 'FlexHomeController@getProjectsByCity')->name('public.project-by-city');
        Route::get('properties/city/{slug?}', 'FlexHomeController@getPropertiesByCity')->name('public.properties-by-city');
        Route::get('properties', 'FlexHomeController@getProperties')->name('public.properties');

        Route::get('properties/feed', 'FlexHomeController@getPropertiesFeed')->name('public.properties_feed');
        Route::get('projects/feeds', 'FlexHomeController@getProjectsFeed')->name('public.projects_feed');
        Route::get('properties/{slug}', 'FlexHomeController@getProperty')->name('public.property');
        Route::get('contact', 'FlexHomeController@contact')->name('public.contact');
        Route::get('careers', 'FlexHomeController@careers')->name('public.careers');
        Route::get('social-wall', 'FlexHomeController@social_wall')->name('public.social');
        Route::get('about', 'FlexHomeController@about')->name('public.about');
        Route::get('team', 'FlexHomeController@team')->name('public.team');
        Route::get('team/{slug}', 'FlexHomeController@getTeam')->name('public.single_agent');
        Route::get('our-blog', 'FlexHomeController@blog')->name('public.blog');
        Route::get('snagging-handover-services', 'FlexHomeController@snagging_handover_services')->name('public.snagging');
        Route::get('developer-services', 'FlexHomeController@developer_services')->name('public.developer_services');
        Route::get('developers-list', 'FlexHomeController@developers_list')->name('public.developers_list');
        Route::get('popular-areas-in-dubai', 'FlexHomeController@areas_list')->name('public.areas_list');
        Route::get('areas', 'FlexHomeController@areas_list')->name('public.areas_list');

        Route::get('property-management-services', 'FlexHomeController@prop_mgmgt_services')->name('public.property_mgmt');
        Route::get('careers/{slug}', 'FlexHomeController@career')->name('public.career');
    });


    Theme::routes();

    Route::group(apply_filters(BASE_FILTER_GROUP_PUBLIC_ROUTE, []), function () {

        Route::get('/', 'FlexHomeController@getIndex')->name('public.index');

        Route::get('sitemap.xml', [
            'as'   => 'public.sitemap',
            'uses' => 'FlexHomeController@getSiteMap',
        ]);

        Route::get('{slug?}' . config('core.base.general.public_single_ending_url'), [
            'as'   => 'public.single',
            'uses' => 'FlexHomeController@getView',
        ]);

        Route::get('ajax/properties', 'FlexHomeController@ajaxGetProperties')->name('public.ajax.properties');
        Route::get('ajax/posts', 'FlexHomeController@ajaxGetPosts')->name('public.ajax.posts');
    });
});
