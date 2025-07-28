<?php

Route::group(['namespace' => 'Botble\Dashboard\Http\Controllers', 'middleware' => 'web'], function () {

    Route::group(['prefix' => config('core.base.general.admin_dir') . '/real-estate', 'middleware' => 'auth'], function () {

        Route::get('settings', [
            'as'   => 'real-estate.settings',
            'uses' => 'RealEstateController@getSettings',
        ]);
        Route::get('generate-thumbs', [
            'as'   => 'real-estate.thumbsgen',
            'uses' => 'DashboardController@generateThumbs',
        ]);
    });
});

Route::group(['namespace' => 'Botble\RealEstate\Http\Controllers', 'middleware' => 'web'], function () {
    Route::get('viewpdf', 'PropertyController@view_pdf')->name('public.viewpdf');
    Route::group(['prefix' => config('core.base.general.admin_dir') . '/real-estate', 'middleware' => 'auth'], function () {

        Route::get('settings', [
            'as'   => 'real-estate.settings',
            'uses' => 'RealEstateController@getSettings',
        ]);


        Route::post('settings', [
            'as'   => 'real-estate.settings',
            'uses' => 'RealEstateController@postSettings',
        ]);
        Route::get('rep/import', 'PropertyController@import_xml')->name('public.imporprop');
        
        Route::group(['prefix' => 'properties', 'as' => 'property.'], function () {
            Route::resource('', 'PropertyController')->parameters(['' => 'property']);

            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'PropertyController@deletes',
                'permission' => 'property.destroy',
            ]);
        });

        Route::group(['prefix' => 'projects', 'as' => 'project.'], function () {
            Route::resource('', 'ProjectController')->parameters(['' => 'project']);

            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'ProjectController@deletes',
                'permission' => 'project.destroy',
            ]);
        });
        Route::group(['prefix' => 'testimonials', 'as' => 'testimonial.'], function () {
            Route::resource('', 'TestimonialsController')->parameters(['' => 'testimonial']);

            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'TestimonialsController@deletes',
                'permission' => 'testimonial.destroy',
            ]);
        });

        Route::group(['prefix' => 'property-features', 'as' => 'property_feature.'], function () {
            Route::resource('', 'FeatureController')->parameters(['' => 'property_feature']);

            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'FeatureController@deletes',
                'permission' => 'property_feature.destroy',
            ]);
        });

        Route::group(['prefix' => 'investors', 'as' => 'investor.'], function () {
            Route::resource('', 'InvestorController')->parameters(['' => 'investor']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'InvestorController@deletes',
                'permission' => 'investor.destroy',
            ]);
        });

        Route::group(['prefix' => 'agents', 'as' => 'agent.'], function () {
            Route::resource('', 'AgentController')->parameters(['' => 'agent']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'AgentController@deletes',
                'permission' => 'agent.destroy',
            ]);
        });


        Route::group(['prefix' => 'dubai_locations', 'as' => 'dubai_location.'], function () {
            Route::resource('', 'DubaiLocationController')->parameters(['' => 'dubai_location']);

            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'DubaiLocationController@deletes',
                'permission' => 'dubai_location.destroy',
            ]);
        });




        Route::group(['prefix' => 'project_sites', 'as' => 'project_site.'], function () {
            Route::resource('', 'ProjectSiteController')->parameters(['' => 'project_site']);

            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'ProjectSiteController@deletes',
                'permission' => 'project_site.destroy',
            ]);
        });



        Route::group(['prefix' => 'consults', 'as' => 'consult.'], function () {
            Route::resource('', 'ConsultController')->parameters(['' => 'consult'])->except(['create', 'store']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'ConsultController@deletes',
                'permission' => 'consult.destroy',
            ]);
        });



        Route::group(['prefix' => 'email_management', 'as' => 'email_management.'], function () {
            Route::resource('', 'EmailManagementController')->parameters(['' => 'email_management'])->except(['create', 'store']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'EmailManagementController@deletes',
                'permission' => 'email_management.destroy',
            ]);
        });


        Route::group(['prefix' => 'categories', 'as' => 'category.'], function () {
            Route::resource('', 'CategoryController')->parameters(['' => 'category']);
            Route::delete('items/destroy', [
                'as'         => 'deletes',
                'uses'       => 'CategoryController@deletes',
                'permission' => 'category.destroy',
            ]);
        });

    });


    Route::post('/project-sites/generate-content', [
    'as' => 'project-sites.generate-content',
    'uses' => 'ProjectSiteController@generateContent',
    'permission' => 'project-sites.create',
    ]);


    Route::post('send-consult', [
        'as'   => 'public.send.consult',
        'uses' => 'PublicController@postSendConsult',
    ]);
});
