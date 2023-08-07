<?php

use App\Http\Controllers\BoxController;
use App\Http\Controllers\PrivacyController;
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

Route::redirect('/', 'admin/login');

Route::get('/privacy/{hashId}', PrivacyController::class)->name('privacy');

Route::get('/box/{folder}/{token}', [BoxController::class, 'index']);
