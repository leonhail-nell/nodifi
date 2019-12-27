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

    // Proxies
    // Route::get('proxies/nodifi/quotes/run', 'Api\Proxies\Nodifi\QuoteController@run');

    JsonApi::register('v1')->authorizer('origin')->routes(function ($api, $router){

        $api->resource('users')->relationships(function ($relation) {
            $relation->hasMany('applications');
            $relation->hasMany('groups');
        });

        // Reference Objects

        $api->resource('approles');
        $api->resource('roles');
        $api->resource('groups');
        $api->resource('types');

        // Primary Objects

        $api->resource('applications')->relationships(function ($relation) {
            $relation->hasMany('assets');
            $relation->hasOne('loan');
            $relation->hasOne('box');
            $relation->hasMany('purchases');
            $relation->hasMany('addresses');
            $relation->hasMany('occupancies');
            $relation->hasMany('people');
            $relation->hasMany('businesses');
            $relation->hasMany('references');
        });
        $api->resource('loans');
        $api->resource('people');
        $api->resource('businesses')->relationships(function ($relation) {
            $relation->hasMany('addresses');
            $relation->hasMany('incomes');
            $relation->hasMany('assets');
            $relation->hasMany('liabilities');
            $relation->hasMany('expenses');
            $relation->hasMany('people');
        });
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

        $api->resource('assets')->relationships(function ($relation) {
            $relation->hasOne('application');
            $relation->hasMany('businesses');
        });
        $api->resource('liabilities');
        $api->resource('incomes');
        $api->resource('expenses');

    });
});



