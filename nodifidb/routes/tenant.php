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
	
});
