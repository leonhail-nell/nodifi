<?php

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::get('/api', function () {
    return view('welcome');
});

Route::get('/examples', 'ExamplesController@index');
Route::get('/dave', 'DaveController@index');
