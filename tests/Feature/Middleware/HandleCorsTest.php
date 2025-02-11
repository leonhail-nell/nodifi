<?php

declare(strict_types=1);

use App\Http\Middleware\HandleCors;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Middleware');

it('has allow all headers on excepted routes', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    config(['cors.excepted_routes' => ['/test-route']]);
    config(['cors.allowed_origins' => ['https://example.com/']]);

    $this->get('/test-route', [
        'Origin' => 'https://this-could-be-anything.com/',
    ])
        ->assertOk()
        ->assertContent('All good!')
        ->assertHeader('Access-Control-Allow-Origin', 'https://this-could-be-anything.com/')
        ->assertHeader('Access-Control-Allow-Methods', 'PATCH, GET, POST, PUT, OPTIONS, DELETE')
        ->assertHeader('Access-Control-Allow-Headers', '*,Authorization');
});

it('has allow origin headers on non excepted routes', function () {
    Route::get('/test-route', fn () => 'All good!')
        ->middleware(HandleCors::class);

    config(['cors.excepted_routes' => ['/not-this-route']]);
    config(['cors.allowed_origins' => ['http://localhost/']]);

    $this->get('/test-route', [
        'Origin' => 'http://localhost/',
    ])
        ->assertOk()
        ->assertContent('All good!')
        ->assertHeader('Access-Control-Allow-Origin', 'http://localhost/')
        ->assertHeaderMissing('Access-Control-Allow-Methods')
        ->assertHeaderMissing('Access-Control-Allow-Headers');
});
