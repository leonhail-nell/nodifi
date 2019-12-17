<?php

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
use CloudCreativity\LaravelJsonApi\Facades\JsonApi;


Route::group(['middleware' => InitializeTenancy::class], function () {

    // Auth : Login
    Route::post('/api/v1/auths', 'Api\v1\UsersController@login')->name('login');

    // Auth : Logout
    Route::delete('/api/v1/auths', 'Api\v1\UsersController@logout')->middleware('auth:api')->name('logout');

    // Api base url
    Route::get('/api/v1/urls', 'Api\v1\UsersController@getUrls')->middleware('auth:api');

    // Proxies
    // Route::get('proxies/nodifi/quotes/run', 'Api\Proxies\Nodifi\QuoteController@run');

    JsonApi::register('v1', ['namespace' => 'Api\v1', 'middleware' => ['auth:api','group.tenants']], function ($api, $router) {

        $api->resource('users')->relationships(function ($relation) {
            $relation->hasMany('applications');
        });

        // Reference Objects

        $api->resource('types');
        $api->resource('roles');
        $api->resource('groups');

        // Primary Objects

        $api->resource('applications')->relationships(function ($relation) {
            $relation->hasMany('assets');
        });
        $api->resource('loans');
        $api->resource('people');
        $api->resource('businesses');
        $api->resource('references');

        // Secondary Objects

        $api->resource('addresses')->relationships(function ($relation) {
            $relation->hasMany('assets');
            $relation->hasMany('expenses');
            $relation->hasMany('incomes');
            $relation->hasMany('occupancies');
            $relation->hasMany('references');
        });
        $api->resource('occupancies');
        $api->resource('purchases');
        $api->resource('boxes');

        // Financial Object

        $api->resource('assets');
        $api->resource('liabilities');
        $api->resource('incomes');
        $api->resource('expenses');

    });
});



