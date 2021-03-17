<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::redirect('/', 'tenant-admin');

Route::middleware(['auth'])->group(function () {
	Route::get('/tenant-admin', 'TenantAdminController@index');
	Route::post('/tenant-admin/add', 'TenantAdminController@add');
	Route::post('/tenant-admin/migrate', 'TenantAdminController@migrate');
	Route::post('/tenant-admin/refresh', 'TenantAdminController@refresh');
	Route::post('/tenant-admin/seed', 'TenantAdminController@seed');
	Route::post('/tenant-admin/setup-flex', 'TenantAdminController@setupFlex');
	Route::post('/tenant-admin/delete', 'TenantAdminController@delete');
	Route::post('/tenant-admin/seed-quotable-app', 'TenantAdminController@seedQuotableApp');
	
	Route::get('/test/box/{folder}/{token}', 'Test\BoxTestController@index');
	
	// Route::get('/box/{folder_id}/{token}', 'Test\BoxTestController@index');
	
	//Route::get('/box/{folder_id}/{token}', 'TenantAdminController@index');
	

});

Route::middleware(['env.not.prod', 'integrators.only'])->group(function () {
	
	Route::get('/api/docs/v1/', 'ApiDocsController@index');
	Route::get('/api/docs/v1/{page}', 'ApiDocsController@page');
	
});