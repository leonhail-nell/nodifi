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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tenant-admin', 'TenantAdminController@index');
Route::post('/tenant-admin/add', 'TenantAdminController@add');
Route::post('/tenant-admin/migrate', 'TenantAdminController@migrate');

use Stancl\Tenancy\Middleware\InitializeTenancy;

Route::middleware(InitializeTenancy::class)->group(function () {
    Route::get('/examples', 'ExamplesController@index');
    Route::get('/dave', 'DaveController@index');
});
