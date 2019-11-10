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

    // Auth : Login
    Route::post('auths', 'Api\v1\UsersController@login');

    Route::group(['middleware' => ['auth:api', 'json.api', 'json.api.validation']], function () {

        // Auth : Logout
        Route::delete('auths', 'Api\v1\UsersController@logout');

        // Users : List
        Route::get('users', 'Api\v1\UsersController@list')->name('users');
        Route::get('users/{id}', 'Api\v1\UsersController@item');
        // Users : Create
        Route::post('users', 'Api\v1\UsersController@create');
    });
});

