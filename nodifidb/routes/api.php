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
	
    Route::post('auths', 'Api\v1\UsersController@login');
    
    //Route::group(['middleware' => ['auth:api', 'json.api', 'json.api.validation']], function () {
	    
    Route::group(['middleware' => ['auth:api']], function () {

        // Auth : Logout
        Route::delete('auths', 'Api\v1\UsersController@logout');

        // Users : List
        Route::get('users', 'Api\v1\UsersController@list')->name('users');
        Route::get('users/{id}', 'Api\v1\UsersController@item');
        // Users : Create
        Route::post('users', 'Api\v1\UsersController@create');

        // Reference Data : CREATE
        /*
         * $this->createRoles();
         * $this->createTypes();
         */

        Route::post('types', 'Api\v1\TypesController@create')->middleware('can:create-types');
        Route::post('roles', 'Api\v1\RolesController@create');

        // Primary Objects : CREATE
        /*
         * $this->createApplications();
         * $this->createLoans();
         * $this->createPeople();
         * $this->createBusinesses();
         * $this->createReferences();
        */

        Route::post('applications', 'Api\v1\ApplicationsController@create');
        Route::post('loans', 'Api\v1\LoansController@create');
        Route::post('people', 'Api\v1\PeopleController@create');
        Route::post('businesses', 'Api\v1\BusinessesController@create');
        Route::post('references', 'Api\v1\ReferencesController@create');

        // Secondary Objects : CREATE
        /*
         * $this->createAddresses();
         * $this->createOccupancies();
         * $this->createPurchases();
         * $this->createBoxes();
         */

        Route::post('addresses', 'Api\v1\AddressesController@create');
        Route::post('occupancies', 'Api\v1\OccupanciesController@create');
        Route::post('purchases', 'Api\v1\PurchasesController@create');
        Route::post('boxes', 'Api\v1\BoxesController@create');

        // Final Objects : CREATE
        /*
         * $this->createAssets();
         * $this->createLiabilities();
         * $this->createIncomes();
         * $this->createExpenses();
         * $this->createLinkers();
         */

        Route::post('assets', 'Api\v1\AssetsController@create');
        Route::post('liabilities', 'Api\v1\LiabilitiesController@create');
        Route::post('incomes', 'Api\v1\IncomesController@create');
        Route::post('expenses', 'Api\v1\ExpensesController@create');
        Route::post('linkers', 'Api\v1\LinkersController@create');

        // Reference Data : LIST

        Route::get('types', 'Api\v1\TypesController@list')->name('types');
        Route::get('roles', 'Api\v1\RolesController@list')->name('roles');

        // Primary Objects : LIST

        Route::get('applications', 'Api\v1\ApplicationsController@list')->name('applications');
        Route::get('loans', 'Api\v1\LoansController@list')->name('loans');
        Route::get('people', 'Api\v1\PeopleController@list')->name('people');
        Route::get('businesses', 'Api\v1\BusinessesController@list')->name('businesses');
        Route::get('references', 'Api\v1\ReferencesController@list')->name('references');

        // Secondary Objects : LIST

        Route::get('addresses', 'Api\v1\AddressesController@list')->name('addresses');
        Route::get('occupancies', 'Api\v1\OccupanciesController@list')->name('occupancies');
        Route::get('purchases', 'Api\v1\PurchasesController@list')->name('purchases');
        Route::get('boxes', 'Api\v1\BoxesController@list')->name('boxes');

        // Final Objects : LIST

        Route::get('assets', 'Api\v1\AssetsController@list')->name('assets');
        Route::get('liabilities', 'Api\v1\LiabilitiesController@list')->name('loans');
        Route::get('incomes', 'Api\v1\IncomesController@list')->name('incomes');
        Route::get('expenses', 'Api\v1\ExpensesController@list')->name('businesses');
        Route::get('linkers', 'Api\v1\LinkersController@list')->name('references');

        /*
         *  NODIFI BASED API
         *
         * */

        Route::get('proxies/nodifi/quotes/run', 'Api\Proxies\Nodifi\QuoteController@run');

    });
});

