<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BoxController;
use App\Http\Controllers\TenantAdminController;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth')->group(function () {
    Route::get('/tenant-admin', [TenantAdminController::class, 'index'])->name('tenant-admin.index');
    Route::post('/tenant-admin/add', [TenantAdminController::class, 'add']);
    Route::post('/tenant-admin/migrate', [TenantAdminController::class, 'migrate']);
    Route::post('/tenant-admin/refresh', [TenantAdminController::class, 'refresh']);
    Route::post('/tenant-admin/seed', [TenantAdminController::class, 'seed']);
    Route::post('/tenant-admin/setup-flex', [TenantAdminController::class, 'setupFlex']);
    Route::post('/tenant-admin/delete', [TenantAdminController::class, 'delete']);
});

Route::redirect('/', 'login');

Route::get('login', [LoginController::class, 'showLoginForm']);
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout']);

Route::get('/box/{folder}/{token}', [BoxController::class, 'index']);
