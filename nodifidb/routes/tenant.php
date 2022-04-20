<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::get('/api', function () {
    return view('welcome');
});

// test routes

Route::group(['prefix' => 'test'], function () {
    Route::get('/examples', 'Test\ExamplesTestController@index');
    Route::get('/dave', 'Test\DaveTestController@index');
    Route::get('/validation', 'Test\ValidationTestController@index');
    Route::get('/move-expired-files', 'Test\MoveFileTestController@index');
    Route::get('/jobs/{resource}', 'Test\JobsTestController@index');
    Route::get('/jobs/salesforce-flow-completed/{flow}/{app_id}', 'Test\JobsTestController@salesforceFlowCompleted');
    Route::get('/salesforce-fetch-broker-data/{broker_id}', 'Test\SalesforceFetchBrokerDataTestController@index');
    Route::get('/simple-kyc', 'Test\SimpleKycTestController@index');
});

Route::middleware('universal')->group(function () {
    Route::redirect('/', 'login');

    Route::get('login', 'Auth\LoginController@showLoginForm')->middleware('redirect.login');
    Route::post('login', 'Auth\LoginController@login');
    Route::post('logout', 'Auth\LoginController@logout');

    Route::get('login/{provider}', 'Auth\ProviderLoginController@redirectToProvider')->name('sso-login');
    Route::get('login/{provider}/callback', 'Auth\ProviderLoginController@handleProviderCallback')->name('sso-callback');

    Route::post('salesforce/authorise', 'Auth\AuthoriseSalesForceCanvas')->name('authorise-salesforce-canvas');
});

Route::middleware('auth')->group(function () {
    Route::get('/api/docs/v1/', 'ApiDocsController@index');
    Route::get('/api/docs/v1/{page}', 'ApiDocsController@page');

    // email testing

    Route::get('/tools/email-tester', 'Tools\EmailTesterController@index');
});
