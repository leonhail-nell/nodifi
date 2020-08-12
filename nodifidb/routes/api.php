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
use App\Http\Helpers\RouteHelpers as Helpers;
use Illuminate\Support\Facades\Route;

$requestsPerMinute = env('REQUESTS_PER_MINUTE', 60); // default

Route::middleware(['tenancy', "throttle:$requestsPerMinute,1"])->group(function () {

    // Auth : Login
    Route::post('/api/v1/auths', 'Api\v1\UsersController@login')->name('login');

    // Auth : Logout
    Route::delete('/api/v1/auths', 'Api\v1\UsersController@logout')->middleware('auth:api')->name('logout');

    // Proxies
    if (!Helpers::isCLI()) {
        Route::get('/proxies/nodifi/quotes/run', 'Api\Proxies\Nodifi\QuoteController@run');
    }

    JsonApi::register('v1')->middleware('resource.validate')->defaultController('JsonApiController')->authorizer('origin')->routes(function ($api, $router){

        $api->resource('users')->relationships(function ($relation) {
            $relation->hasMany('applications');
            $relation->hasMany('groups');
            $relation->hasOne('role');
        });

        // Reference Objects

        $api->resource('approles');
        $api->resource('roles');

        $api->resource('groups')->relationships(function ($relation) {
            $relation->hasMany('users');
        });

        $api->resource('kinds');

        $api->resource('locations');

        $api->resource('validations');

        // Primary Objects

        // Only allow validation for FAM resources
        // NOTE: Unsure of how this will  affect the relationship routes
        Route::middleware('resource.validate')->group(function () use ($api)
        {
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
                $relation->hasMany('validations')->readOnly();
                $relation->hasMany('flow-statuses');
                $relation->hasMany('step-statuses');
            })->routes(function ($applications) {
                $applications->get('{record}/validate', 'ValidationController@validateApplication');
            });

            $api->resource('loans')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('businesses');
                $relation->hasMany('people');
                $relation->hasMany('references');
            });

            $api->resource('people')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('addresses');
                $relation->hasMany('incomes');
                $relation->hasMany('assets');
                $relation->hasMany('liabilities');
                $relation->hasMany('expenses');
                $relation->hasMany('occupancies');
                $relation->hasMany('references');
                $relation->hasMany('businesses');
                $relation->hasMany('loans');
            });

            $api->resource('businesses')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('addresses');
                $relation->hasMany('incomes');
                $relation->hasMany('assets');
                $relation->hasMany('liabilities');
                $relation->hasMany('expenses');
                $relation->hasMany('people');
                $relation->hasMany('businesses');
            });

            $api->resource('references')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasOne('address');
                $relation->hasOne('person');
            });

            // Secondary Objects

            $api->resource('addresses')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('assets');
                $relation->hasMany('businesses');
                $relation->hasMany('expenses');
                $relation->hasMany('incomes');
                $relation->hasMany('occupancies');
                $relation->hasMany('references');
            });

            $api->resource('occupancies')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasOne('address');
                $relation->hasOne('person');
            });

            $api->resource('purchases')->relationships(function ($relation) {
                $relation->hasOne('application');
            });

            $api->resource('boxes')->relationships(function ($relation) {
                $relation->hasOne('application');
            });

            // Financial Object

            $api->resource('assets')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('businesses');
                $relation->hasMany('people');
                $relation->hasOne('address');
                $relation->hasMany('incomes');
                $relation->hasMany('liabilities');
                $relation->hasMany('expenses');
            });

            $api->resource('liabilities')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('businesses');
                $relation->hasMany('people');
                $relation->hasMany('assets');
                $relation->hasMany('expenses');
            });

            $api->resource('incomes')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('businesses');
                $relation->hasMany('people');
                $relation->hasOne('address');
                $relation->hasMany('assets');
            });

            $api->resource('expenses')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('businesses');
                $relation->hasMany('people');
                $relation->hasOne('address');
                $relation->hasMany('assets');
                $relation->hasMany('liabilities');
            });

            $api->resource('visas');

        });

        // flex
        $api->resource('blocks')->relationships(function ($relation) {
            $relation->hasOne('step');
            $relation->hasOne('component');
            $relation->hasOne('space');
            $relation->hasMany('settings');
            $relation->hasMany('subscriptions');
        });

        $api->resource('components')->relationships(function ($relation) {
            $relation->hasMany('blocks');
        });


        $api->resource('flows')->relationships(function ($relation) {
            $relation->hasMany('steps');
            $relation->hasMany('flow-statuses');
            $relation->hasMany('step-statuses');
        });

        $api->resource('flow-statuses')->relationships(function ($relation) {
            $relation->hasOne('application');
            $relation->hasOne('flow');
            $relation->hasMany('step-statuses');
        });

        $api->resource('layouts')->relationships(function ($relation) {
            $relation->hasMany('steps');
            $relation->hasMany('spaces');
        });

        $api->resource('settings')->relationships(function ($relation) {
            $relation->hasOne('block');
        });

        $api->resource('spaces')->relationships(function ($relation) {
            $relation->hasMany('blocks');
            $relation->hasMany('layouts');
        });

        $api->resource('steps')->relationships(function ($relation) {
            $relation->hasOne('flow');
            $relation->hasOne('layout');
            $relation->hasMany('blocks');
            $relation->hasMany('step-statuses');
        });

        $api->resource('step-statuses')->relationships(function ($relation) {
            $relation->hasOne('flow-status');
            $relation->hasOne('step');
            $relation->hasOne('flow');
            $relation->hasOne('application');
        });

        $api->resource('subscriptions')->relationships(function ($relation) {
            $relation->hasMany('blocks');
        });
    });
});
