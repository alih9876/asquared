<?php

Route::group(['namespace' => 'Botble\Career\Http\Controllers', 'middleware' => 'web'], function () {
    Route::post('career/apply', [
        'as'   => 'public.career.apply',
        'uses' => 'CareerController@postApplyJob',
    ]);

    Route::group(['prefix' => config('core.base.general.admin_dir'), 'middleware' => 'auth'], function () {

        Route::resource('careers', 'CareerController', ['names' => 'career']);

        Route::get('career/applicants', [
        'as'   => 'career.applicants',
        'uses' => 'CareerController@applicants',
    ]);

        Route::group(['prefix' => 'careers'], function () {

            Route::delete('items/destroy', [
                'as'         => 'career.deletes',
                'uses'       => 'CareerController@deletes',
                'permission' => 'career.destroy',
            ]);
            Route::delete('items/destroyApplicant', [
                'as'         => 'career.deletesApplicants',
                'uses'       => 'CareerController@deletesApplicants',
                'permission' => 'career.destroy',
            ]);
            Route::delete('items/destroyApplicant', [
                'as'         => 'career.destroyApplicant',
                'uses'       => 'CareerController@destroyApplicant',
                'permission' => 'career.destroy',
            ]);
        });
    });

});
