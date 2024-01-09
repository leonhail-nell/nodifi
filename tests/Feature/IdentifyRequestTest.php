<?php

declare(strict_types=1);

use App\Http\Middleware\IdentifyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Route::get('/test-request-identification', fn () => 'response')->middleware(IdentifyRequest::class);
});

afterEach(function () {
    Str::createUuidsNormally();
});

it('identifies a request', function () {
    Str::createUuidsUsing(fn () => 'totally-random-string');

    $this
        ->get('/test-request-identification')
        ->assertOk()
        ->assertHeader('X-Request-ID', 'totally-random-string');
});

it('only identifies a request when requested', function () {
    $this->withoutMiddleware(IdentifyRequest::class);

    $this
        ->get('/test-request-identification')
        ->assertOk()
        ->assertHeaderMissing('X-Request-ID');
});

it('does not override a request id if already set', function () {
    $this
        ->withHeader('X-Request-ID', 'this is the request id')
        ->get('/test-request-identification')
        ->assertOk()
        ->assertHeader('X-Request-ID', 'this is the request id');
});

it('set the request id on the request', function () {
    Str::createUuidsUsing(fn () => 'totally-random-id');

    Route::get('/another-test-request', function (Request $request) {
        return $request->header('X-Request-ID');
    })->middleware(IdentifyRequest::class);

    $this
        ->get('/another-test-request')
        ->assertOk()
        ->assertSee('totally-random-id');
});
