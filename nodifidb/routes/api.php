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
    Route::post('auths', 'Api\v1\UsersController@login')->name('login');

    // Api base url
    Route::get('urls', 'Api\v1\UsersController@getUrls')->middleware('auth:api');

    Route::group(['middleware' => ['group.tenants', 'auth:api', 'headers', 'json.api', 'json.api.validation']], function () {

        /*
		* ------------------------------
		*	LIST
		* ------------------------------
		*/

        // Users : LIST

        Route::get('users', 'Api\v1\UsersController@list')->name('users');
        Route::get('users/{id}', 'Api\v1\UsersController@item')->name('users.item');

        // Reference Data : LIST

        Route::get('types', 'Api\v1\TypesController@list')->name('types');
        Route::get('types/{id}', 'Api\v1\TypesController@item')->name('types-item');
        Route::get('roles', 'Api\v1\RolesController@list')->name('roles');
        Route::get('roles/{id}', 'Api\v1\RolesController@item')->name('roles-item');
        Route::get('groups', 'Api\v1\GroupsController@list')->name('groups');
        Route::get('groups/{id}', 'Api\v1\GroupsController@item')->name('groups-item');

        // Primary Objects : LIST

        Route::get('applications', 'Api\v1\ApplicationsController@list')->name('applications');
        Route::get('applications/{id}', 'Api\v1\ApplicationsController@item')->name('applications-item');
        Route::get('loans', 'Api\v1\LoansController@list')->name('loans');
        Route::get('loans/{id}', 'Api\v1\LoansController@item')->name('loans-item');
        Route::get('people', 'Api\v1\PeopleController@list')->name('people');
        Route::get('people/{id}', 'Api\v1\PeopleController@item')->name('people-item');
        Route::get('businesses', 'Api\v1\BusinessesController@list')->name('businesses');
        Route::get('businesses/{id}', 'Api\v1\BusinessesController@item')->name('businesses-item');
        Route::get('references', 'Api\v1\ReferencesController@list')->name('references');
        Route::get('references/{id}', 'Api\v1\ReferencesController@item')->name('references-item');

        // Secondary Objects : LIST

        Route::get('addresses', 'Api\v1\AddressesController@list')->name('addresses');
        Route::get('addresses/{id}', 'Api\v1\AddressesController@item')->name('addresses-item');
        Route::get('occupancies', 'Api\v1\OccupanciesController@list')->name('occupancies');
        Route::get('occupancies/{id}', 'Api\v1\OccupanciesController@item')->name('occupancies-item');
        Route::get('purchases', 'Api\v1\PurchasesController@list')->name('purchases');
        Route::get('purchases/{id}', 'Api\v1\PurchasesController@item')->name('purchases-item');
        Route::get('boxes', 'Api\v1\BoxesController@list')->name('boxes');
        Route::get('boxes/{id}', 'Api\v1\BoxesController@item')->name('boxes-item');

        // Financial Objects : LIST

        Route::get('assets', 'Api\v1\AssetsController@list')->name('assets');
        Route::get('assets/{id}', 'Api\v1\AssetsController@item')->name('assets-item');
        Route::get('liabilities', 'Api\v1\LiabilitiesController@list')->name('liabilities');
        Route::get('liabilities/{id}', 'Api\v1\LiabilitiesController@item')->name('liabilities-item');
        Route::get('incomes', 'Api\v1\IncomesController@list')->name('incomes');
        Route::get('incomes/{id}', 'Api\v1\IncomesController@item')->name('incomes-item');
        Route::get('expenses', 'Api\v1\ExpensesController@list')->name('expenses');
        Route::get('expenses/{id}', 'Api\v1\ExpensesController@item')->name('expenses-item');
        Route::get('linkers', 'Api\v1\LinkersController@list')->name('linkers');
        Route::get('linkers/{id}', 'Api\v1\LinkersController@item')->name('linkers-item');

        /*
        * ------------------------------
        *	CREATE
        * ------------------------------
        */

        // Users : CREATE

        Route::post('users', 'Api\v1\UsersController@create')->name('users-create');

        // Reference Data : CREATE

        Route::post('types', 'Api\v1\TypesController@create')->name('types-create');
        Route::post('roles', 'Api\v1\RolesController@create')->name('roles-create');
        Route::post('groups', 'Api\v1\GroupsController@create')->name('groups-create');

        // Primary Objects : CREATE

        Route::post('applications', 'Api\v1\ApplicationsController@create')->name('applications-create');
        Route::post('loans', 'Api\v1\LoansController@create')->name('loans-create');
        Route::post('people', 'Api\v1\PeopleController@create')->name('people-create');
        Route::post('businesses', 'Api\v1\BusinessesController@create')->name('businesses-create');
        Route::post('references', 'Api\v1\ReferencesController@create')->name('references-create');

        // Secondary Objects : CREATE

        Route::post('addresses', 'Api\v1\AddressesController@create')->name('addresses-create');
        Route::post('occupancies', 'Api\v1\OccupanciesController@create')->name('occupancies-create');
        Route::post('purchases', 'Api\v1\PurchasesController@create')->name('purchases-create');
        Route::post('boxes', 'Api\v1\BoxesController@create')->name('boxes-create');

        // Financial Objects : CREATE

        Route::post('assets', 'Api\v1\AssetsController@create')->name('assets-create');
        Route::post('liabilities', 'Api\v1\LiabilitiesController@create')->name('liabilities-create');
        Route::post('incomes', 'Api\v1\IncomesController@create')->name('incomes-create');
        Route::post('expenses', 'Api\v1\ExpensesController@create')->name('expenses-create');
        Route::post('linkers', 'Api\v1\LinkersController@create')->name('linkers-create');

        /*
        * ------------------------------
        *	UPDATE
        * ------------------------------
        */

        // Users : UPDATE

        Route::put('users/{id}', 'Api\v1\UsersController@update')->name('user-update');

        // Reference Data : UPDATE

        Route::put('types/{id}', 'Api\v1\TypesController@update')->name('types-update');
        Route::put('roles/{id}', 'Api\v1\RolesController@update')->name('roles-update');
        Route::put('groups/{id}', 'Api\v1\GroupsController@update')->name('groups-update');

        // Primary Objects : UPDATE

        Route::put('applications/{id}', 'Api\v1\ApplicationsController@update')->name('applications-update');
        Route::put('loans/{id}', 'Api\v1\LoansController@update')->name('loans-update');
        Route::put('people/{id}', 'Api\v1\PeopleController@update')->name('people-update');
        Route::put('businesses/{id}', 'Api\v1\BusinessesController@update')->name('businesses-update');
        Route::put('references/{id}', 'Api\v1\ReferencesController@update')->name('references-update');

        // Secondary Objects : UPDATE

        Route::put('addresses/{id}', 'Api\v1\AddressesController@update')->name('addresses-update');
        Route::put('occupancies/{id}', 'Api\v1\OccupanciesController@update')->name('occupancies-update');
        Route::put('purchases/{id}', 'Api\v1\PurchasesController@update')->name('purchases-update');
        Route::put('boxes/{id}', 'Api\v1\BoxesController@update')->name('boxes-update');

        // Financial Objects : UPDATE

        Route::put('assets/{id}', 'Api\v1\AssetsController@update')->name('assets-update');
        Route::put('liabilities/{id}', 'Api\v1\LiabilitiesController@update')->name('liabilities-update');
        Route::put('incomes/{id}', 'Api\v1\IncomesController@update')->name('incomes-update');
        Route::put('expenses/{id}', 'Api\v1\ExpensesController@update')->name('expenses-update');
        Route::put('linkers/{id}', 'Api\v1\LinkersController@update')->name('linkers-update');


        /*
        * ------------------------------
        *	DELETE
        * ------------------------------
        */

        // Auth : DELETE (logout)

        Route::delete('auths', 'Api\v1\UsersController@logout')->name('logout');

        // Users : DELETE

        Route::delete('users/{id}', 'Api\v1\UsersController@delete')->name('user-delete');

        // Reference Data : DELETE

        Route::delete('types/{id}', 'Api\v1\TypesController@delete')->name('types-delete');
        Route::delete('roles/{id}', 'Api\v1\RolesController@delete')->name('roles-delete');
        Route::delete('groups/{id}', 'Api\v1\GroupsController@delete')->name('groups-delete');

        // Primary Objects : DELETE

        Route::delete('applications/{id}', 'Api\v1\ApplicationsController@delete')->name('applications-delete');
        Route::delete('loans/{id}', 'Api\v1\LoansController@delete')->name('loans-delete');
        Route::delete('people/{id}', 'Api\v1\PeopleController@delete')->name('people-delete');
        Route::delete('businesses/{id}', 'Api\v1\BusinessesController@delete')->name('business-delete');
        Route::delete('references/{id}', 'Api\v1\ReferencesController@delete')->name('references-delete');

        // Secondary Objects : DELETE

        Route::delete('addresses/{id}', 'Api\v1\AddressesController@delete')->name('addresses-delete');
        Route::delete('occupancies/{id}', 'Api\v1\OccupanciesController@delete')->name('occupancies-delete');
        Route::delete('purchases/{id}', 'Api\v1\PurchasesController@delete')->name('purchases-delete');
        Route::delete('boxes/{id}', 'Api\v1\BoxesController@delete')->name('boxes-delete');

        // Financial Objects : DELETE

        Route::delete('assets/{id}', 'Api\v1\AssetsController@delete')->name('assets-delete');
        Route::delete('liabilities/{id}', 'Api\v1\LiabilitiesController@delete')->name('liabilities-delete');
        Route::delete('incomes/{id}', 'Api\v1\IncomesController@delete')->name('incomes-delete');
        Route::delete('expenses/{id}', 'Api\v1\ExpensesController@delete')->name('expenses-delete');
        Route::delete('linkers/{id}', 'Api\v1\LinkersController@delete')->name('linkers-delete');


        /*
         *  NODIFI BASED API
         *
         * */

        Route::get('proxies/nodifi/quotes/run', 'Api\Proxies\Nodifi\QuoteController@run');

    });
});

