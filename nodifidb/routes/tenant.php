<?php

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
	Route::get('/jobs/{resource}', 'Test\JobsTestController@index');
	Route::get('/salesforce-fetch-broker-data/{broker_id}', 'Test\SalesforceFetchBrokerDataTestController@index');

});

Route::get('login', 'Auth\LoginController@showLoginForm');
Route::post('login', 'Auth\LoginController@login');
Route::post('logout', 'Auth\LoginController@logout');

Route::get('/api/docs/v1/', 'ApiDocsController@index');
Route::get('/api/docs/v1/{page}', 'ApiDocsController@page');
