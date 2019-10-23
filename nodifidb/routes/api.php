<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//Route::middleware('auth:api')->get('/user', function (Request $request) {
//    return $request->user();
//});

use Stancl\Tenancy\Middleware\InitializeTenancy;

Route::group(['prefix' => 'v1', 'middleware' => InitializeTenancy::class], function () {
    Route::post('login', 'Api\v1\UsersController@auth');
    Route::group(['middleware' => ['auth:api', 'json.api', 'json.api.validation']], function () {
        Route::get('users', 'Api\v1\UsersController@list');
        Route::post('users', 'Api\v1\UsersController@create')->name('users');
    });
});
