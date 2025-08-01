<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('handle_test', 'HomeController@handleTest');


Route::post('/receive-bayut-leads', 'HomeController@receiveBayutLeads');
Route::post('/receive-property-finder-leads', 'HomeController@receivePropertyFinderLeads');


// Route::post('/receive-created-leads', 'HomeController@receiveCreatedBayutLeads');




Route::get('/run_test_lead_sync', function () {
    // Run the command and capture output
    Artisan::call('leads:sync');

    // Optional: get output
    $output = Artisan::output();

    return "Command executed successfully: <pre>$output</pre>";
});




Route::get('run-migrations',function () {
    $exitCode = 
    Artisan::call('migrate', [
                    '--force' => true
    ]);
    print_r('Migration Command Executed Successfully');
    print_r('<br>');
    return $exitCode;
})->name('run-migrations');


