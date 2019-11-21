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

Route::group(['prefix'=> 'v1', 'middleware' => InitializeTenancy::class], function () {
	
	/*
	* ------------------------------
	* ------------------------------
	*	UNAUTHENTICATED ROUTES
	* ------------------------------
	* ------------------------------
	*/
	
    //Route::post('login', 'Api\v1\UsersController@auth');

    // Auth : CREATE (login)
    
    Route::post('auths', 'Api\v1\UsersController@login');
    
    Route::group(['middleware' => ['headers' , 'auth:api', 'json.api', 'json.api.validation']], function () {
	    
	//Route::group(['middleware' => ['auth:api']], function () {
	    		
		/*
		* ------------------------------
		* ------------------------------
		*	AUTHENTICATED ROUTES
		* ------------------------------
		* ------------------------------
		*/
	    		
		/*
		* ------------------------------
		*	LIST
		* ------------------------------
		*/
		
        // Users : LIST
        
        Route::get('users', 'Api\v1\UsersController@list');
        Route::get('users/{id}', 'Api\v1\UsersController@item');

        // Reference Data : LIST

        Route::get('types', 'Api\v1\TypesController@list')->name('types');
        Route::get('types', 'Api\v1\TypesController@list');
        Route::get('roles', 'Api\v1\RolesController@list')->name('roles');
        Route::get('roles', 'Api\v1\RolesController@list');

        // Primary Objects : LIST

        Route::get('applications', 'Api\v1\ApplicationsController@list')->name('applications');
        Route::get('applications/{id}', 'Api\v1\ApplicationsController@item');
        Route::get('loans', 'Api\v1\LoansController@list')->name('loans');
        Route::get('loans/{id}', 'Api\v1\LoansController@item');
        Route::get('people', 'Api\v1\PeopleController@list')->name('people');
        Route::get('people/{id}', 'Api\v1\PeopleController@item');
        Route::get('businesses', 'Api\v1\BusinessesController@list')->name('businesses');
        Route::get('businesses/{id}', 'Api\v1\BusinessesController@item');
        Route::get('references', 'Api\v1\ReferencesController@list')->name('references');
        Route::get('references/{id}', 'Api\v1\ReferencesController@item');

        // Secondary Objects : LIST

        Route::get('addresses', 'Api\v1\AddressesController@list')->name('addresses');
        Route::get('addresses/{id}', 'Api\v1\AddressesController@item');
        Route::get('occupancies', 'Api\v1\OccupanciesController@list')->name('occupancies');
        Route::get('occupancies/{id}', 'Api\v1\OccupanciesController@item');
        Route::get('purchases', 'Api\v1\PurchasesController@list')->name('purchases');
        Route::get('purchases/{id}', 'Api\v1\PurchasesController@item');
        Route::get('boxes', 'Api\v1\BoxesController@list')->name('boxes');
        Route::get('boxes/{id}', 'Api\v1\BoxesController@item');

        // Final Objects : LIST

        Route::get('assets', 'Api\v1\AssetsController@list')->name('assets');
        Route::get('assets/{id}', 'Api\v1\AssetsController@item');
        Route::get('liabilities', 'Api\v1\LiabilitiesController@list')->name('loans');
        Route::get('liabilities/{id}', 'Api\v1\LiabilitiesController@item');
        Route::get('incomes', 'Api\v1\IncomesController@list')->name('incomes');
        Route::get('incomes/{id}', 'Api\v1\IncomesController@item');
        Route::get('expenses', 'Api\v1\ExpensesController@list')->name('businesses');
        Route::get('expenses/{id}', 'Api\v1\ExpensesController@item');
        Route::get('linkers', 'Api\v1\LinkersController@list')->name('references');
        Route::get('linkers/{id}', 'Api\v1\LinkersController@item');
		
		/*
		* ------------------------------
		*	CREATE
		* ------------------------------
		*/
		
        // Users : CREATE
		
        Route::post('users', 'Api\v1\UsersController@create')->name('users');
        
        // Reference Data : CREATE

        Route::post('types', 'Api\v1\TypesController@create')->middleware('can:create-types');
        Route::post('roles', 'Api\v1\RolesController@create');

        // Primary Objects : CREATE
        
        Route::post('applications', 'Api\v1\ApplicationsController@create');
        Route::post('loans', 'Api\v1\LoansController@create');
        Route::post('people', 'Api\v1\PeopleController@create');
        Route::post('businesses', 'Api\v1\BusinessesController@create');
        Route::post('references', 'Api\v1\ReferencesController@create');

        // Secondary Objects : CREATE

        Route::post('addresses', 'Api\v1\AddressesController@create');
        Route::post('occupancies', 'Api\v1\OccupanciesController@create');
        Route::post('purchases', 'Api\v1\PurchasesController@create');
        Route::post('boxes', 'Api\v1\BoxesController@create');

        // Final Objects : CREATE
        
        Route::post('assets', 'Api\v1\AssetsController@create');
        Route::post('liabilities', 'Api\v1\LiabilitiesController@create');
        Route::post('incomes', 'Api\v1\IncomesController@create');
        Route::post('expenses', 'Api\v1\ExpensesController@create');
        Route::post('linkers', 'Api\v1\LinkersController@create');
		
		/*
		* ------------------------------
		*	UPDATE
		* ------------------------------
		*/

        // Reference Data : UPDATE

        Route::put('types/{id}', 'Api\v1\TypesController@update');
        Route::put('roles/{id}', 'Api\v1\RolesController@update');

        // Primary Objects : UPDATE

        Route::put('applications/{id}', 'Api\v1\ApplicationsController@update');
        Route::put('loans/{id}', 'Api\v1\LoansController@update');
        Route::put('people/{id}', 'Api\v1\PeopleController@update');
        Route::put('businesses/{id}', 'Api\v1\BusinessesController@update');
        Route::put('references/{id}', 'Api\v1\ReferencesController@update');

        // Secondary Objects : UPDATE

        Route::put('addresses/{id}', 'Api\v1\AddressesController@update');
        Route::put('occupancies/{id}', 'Api\v1\OccupanciesController@update');
        Route::put('purchases/{id}', 'Api\v1\PurchasesController@update');
        Route::put('boxes/{id}', 'Api\v1\BoxesController@update');

        // Final Objects : UPDATE

        Route::put('assets/{id}', 'Api\v1\AssetsController@update');
        Route::put('liabilities/{id}', 'Api\v1\LiabilitiesController@update');
        Route::put('incomes/{id}', 'Api\v1\IncomesController@update');
        Route::put('expenses/{id}', 'Api\v1\ExpensesController@update');
        Route::put('linkers/{id}', 'Api\v1\LinkersController@update');

		
		/*
		* ------------------------------
		*	DELETE
		* ------------------------------
		*/

        // Auth : DELETE (logout)
        
        Route::delete('auths', 'Api\v1\UsersController@logout');
        
        // Reference Data : DELETE

        Route::delete('types/{id}', 'Api\v1\TypesController@delete');
        Route::delete('roles/{id}', 'Api\v1\RolesController@delete');

        // Primary Objects : DELETE

        Route::delete('applications/{id}', 'Api\v1\ApplicationsController@delete');
        Route::delete('loans/{id}', 'Api\v1\LoansController@delete');
        Route::delete('people/{id}', 'Api\v1\PeopleController@delete');
        Route::delete('businesses/{id}', 'Api\v1\BusinessesController@delete');
        Route::delete('references/{id}', 'Api\v1\ReferencesController@delete');

        // Secondary Objects : DELETE

        Route::delete('addresses/{id}', 'Api\v1\AddressesController@delete');
        Route::delete('occupancies/{id}', 'Api\v1\OccupanciesController@delete');
        Route::delete('purchases/{id}', 'Api\v1\PurchasesController@delete');
        Route::delete('boxes/{id}', 'Api\v1\BoxesController@delete');

        // Final Objects : DELETE

        Route::delete('assets/{id}', 'Api\v1\AssetsController@delete');
        Route::delete('liabilities/{id}', 'Api\v1\LiabilitiesController@delete');
        Route::delete('incomes/{id}', 'Api\v1\IncomesController@delete');
        Route::delete('expenses/{id}', 'Api\v1\ExpensesController@delete');
        Route::delete('linkers/{id}', 'Api\v1\LinkersController@delete');


        /*
         *  NODIFI BASED API
         *
         * */

        Route::get('proxies/nodifi/quotes/run', 'Api\Proxies\Nodifi\QuoteController@run');
		
		
		/*
		* ------------------------------
		*	TESTING
		* ------------------------------
		*/
        
        // Primary Objects : CREATE
        
        /*
         * $this->createApplications();
         * $this->createLoans();
         * $this->createPeople();
         * $this->createBusinesses();
         * $this->createReferences();
        */
        
        // Secondary Objects : CREATE
        
        /*
         * $this->createAddresses();
         * $this->createOccupancies();
         * $this->createPurchases();
         * $this->createBoxes();
         */
		
        // Final Objects : CREATE
        
        /*
         * $this->createAssets();
         * $this->createLiabilities();
         * $this->createIncomes();
         * $this->createExpenses();
         * $this->createLinkers();
         */
         
		
/*
=======
Route::group(['prefix' => 'v1', 'middleware' => InitializeTenancy::class], function () {
    Route::post('login', 'Api\v1\UsersController@auth');
    Route::group(['middleware' => ['auth:api', 'json.api', 'json.api.validation']], function () {
        Route::get('users', 'Api\v1\UsersController@list');
        Route::post('users', 'Api\v1\UsersController@create')->name('users');
        Route::post('applications', 'Api\v1\ApplicationsController@create')->name('applications');
        Route::post('types', 'Api\v1\TypesController@create')->name('types');
        Route::post('roles', 'Api\v1\RolesController@create')->name('roles');
>>>>>>> feature/LIG-2553-jsonapi-specifications-be
*/
    });
});

