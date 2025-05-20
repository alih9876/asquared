<?php
Route::group(['namespace' => 'Botble\Dashboard\Http\Controllers', 'middleware' => 'web'], function () {
    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {
        Route::get('', [
            'as'         => 'dashboard.index',
            'uses'       => 'DashboardController@getDashboard',
            'permission' => false,
        ]);

        Route::group(['prefix' => 'widgets', 'permission' => false], function () {






            Route::get('hide', [
                'as'   => 'dashboard.hide_widget',
                'uses' => 'DashboardController@getHideWidget',
            ]);

            Route::post('hides', [
                'as'   => 'dashboard.hide_widgets',
                'uses' => 'DashboardController@postHideWidgets',
            ]);

            Route::post('order', [
                'as'   => 'dashboard.update_widget_order',
                'uses' => 'DashboardController@postUpdateWidgetOrder',
            ]);

            Route::post('setting-item', [

                'as'   => 'dashboard.edit_widget_setting_item',
                'uses' => 'DashboardController@postEditWidgetSettingItem',
            ]);
        });
    });


    Route::get('admin/dashboard',[
    'uses' => 'DashboardController@admin_dashboard',
    'as' => 'admin/dashboard',
    ]);

    Route::get('agent/dashboard',[
    'uses' => 'DashboardController@admin_dashboard',
    'as' => 'admin/dashboard',
    ]);

    Route::get('client/my-account',[
    'uses' => 'DashboardController@client_dashboard',
    'as' => 'client/my-account',
    ]);



    Route::get('admin/properties',[
    'uses' => 'DashboardController@admin_property_list',
    'as' => 'admin/properties',
    ]);
    Route::get('agent/bookings',[
    'uses' => 'DashboardController@bookings',
    'as' => 'admin/bookings',
    ]);

    Route::get('client/bookings',[
    'uses' => 'DashboardController@bookings',
    'as' => 'admin/bookings',
    ]);

    Route::get('agent/offers',[
    'uses' => 'DashboardController@offers',
    'as' => 'admin/offers',
    ]);

    Route::get('client/offers',[
    'uses' => 'DashboardController@offers',
    'as' => 'admin/offers',
    ]);

    Route::get('client/favorites',[
    'uses' => 'DashboardController@favorites',
    'as' => 'admin/favorites',
    ]);

    Route::get('admin/agentoffers',[
    'uses' => 'DashboardController@agentoffers',
    'as' => 'admin/agentoffers',
    ]);

    Route::get('admin/rejectOffer',[
    'uses' => 'DashboardController@rejectOffer',
    'as' => 'admin/rejectOffer',
    ]);

    Route::get('admin/acceptOffer',[
    'uses' => 'DashboardController@acceptOffer',
    'as' => 'admin/acceptOffer',
    ]);

    Route::post('admin/get/subChilds',[
        'uses' => 'DashboardController@get_properties_child',
        'as' => 'admin/get/subChilds',
        ]);


Route::get('admin/create-properties',[
    'uses' => 'DashboardController@admin_property_create',
    'as' => 'admin/create-properties',
    ]);
Route::get('admin/import-properties',[
    'uses' => 'DashboardController@import_properties',
    'as' => 'admin/import-properties',
    ]);
Route::post('admin/bulk-actions',[
    'uses' => 'DashboardController@bulk_actions',
    'as' => 'admin/bulk-actions',
    ]);
Route::post('admin-import-properties',[
    'uses' => 'DashboardController@import_properties_excel',
    'as' => 'admin-import-properties',
    ]);



Route::post('admin-save-property',[
    'uses' => 'DashboardController@admin_save_property',
    'as' => 'admin-save-property',
    ]);
Route::get('ajax-locations', 'DashboardController@ajaxLocations')->name('admin.ajax.locations');

Route::post('get-property-type', 'DashboardController@admin_get_property_type')->name('get-property-type');

Route::post('get-property-type-list', 'DashboardController@admin_get_property_type_list')->name('get-property-type-list');

Route::post('get-property-features', 'DashboardController@admin_get_property_features')->name('get-property-features');



Route::get('get-property-list-search',[
    'uses' => 'DashboardController@get_property_list_search',
    'as' => 'get-property-list-search',
    ]);

Route::get('admin-unpublish-property/{id}',[
    'uses' => 'DashboardController@admin_unpublish_property',
    'as' => 'admin-unpublish-property',
    ]);
Route::get('admin-reject-property/{id}',[
    'uses' => 'DashboardController@admin_reject_property',
    'as' => 'admin-reject-property',
    ]);




Route::post('get-fitltered-values', 'DashboardController@get_fitltered_values')->name('get-fitltered-values');


Route::post('get_sub_communities', 'DashboardController@get_sub_communities')->name('get_sub_communities');

Route::post('get_sub_properties', 'DashboardController@get_sub_properties')->name('get_sub_properties');



Route::post('upload-temp-image',[
    'uses' => 'DashboardController@upload_temp_image',
    'as' => 'upload-temp-image',
    ]);


Route::post('swap-images-property',[
    'uses' => 'DashboardController@swap_images_property',
    'as' => 'swap-images-property',
    ]);




Route::get('admin/edit/property/{id}',[
    'uses' => 'DashboardController@admin_property_edit',
    'as' => 'admin/edit/property',
    ]);


Route::get('admin/delete/property/{id}',[
    'uses' => 'DashboardController@admin_property_delete',
    'as' => 'admin/delete/property',
    ]);


Route::post('admin-update-property',[
    'uses' => 'DashboardController@admin_property_update',
    'as' => 'admin-update-property',
    ]);


Route::get('admin/remove/image/{slug}/{id}',[
    'uses' => 'DashboardController@admin_remove_image',
    'as' => 'admin/remove/image',
    ]);


Route::get('custom_logout',[
    'uses' => 'DashboardController@custom_logout',
    'as' => 'custom_logout',
    ]);
Route::get('agent/dashboard',[
    'uses' => 'AgentController@agent_dashboard',
    'as' => 'agent/dashboard',
    ]);


Route::get('agent-listing',[
    'uses' => 'AgentController@agent_property_list',
    'as' => 'agent-listing',
    ]);


Route::get('agent/create-properties',[
    'uses' => 'AgentController@agent_property_create',
    'as' => 'agent/create-properties',
    ]);


Route::post('agent-save-property',[
    'uses' => 'AgentController@agent_save_property',
    'as' => 'agent-save-property',
    ]);

/*
Route::get('ajax-locations', 'DashboardController@ajaxLocations')->name('admin.ajax.locations');*/

Route::get('agent/edit/property/{id}',[
    'uses' => 'AgentController@agent_property_edit',
    'as' => 'agent/edit/property',
    ]);


Route::get('agent/delete/property/{id}',[
    'uses' => 'AgentController@agent_property_delete',
    'as' => 'agent/delete/property',
    ]);


Route::post('agent-update-property',[
    'uses' => 'AgentController@agent_property_update',
    'as' => 'agent-update-property',
    ]);

Route::get('agent-kpi',[
    'uses' => 'AgentController@agent_kpi',
    'as' => 'agent-kpi',
    ]);


});
