<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\Http\Middleware\IdentifyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Ramsey\Uuid\Lazy\LazyUuidFromString;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Route::get('/test-request-identification', fn () => 'response')->middleware(IdentifyRequest::class);
});

afterEach(function () {
    Str::createUuidsNormally();
});

it('identifies a request', function () {
    Str::createUuidsUsing(fn () => new LazyUuidFromString('totally-random-string'));

    $this
        ->get('/test-request-identification')
        ->assertOk()
        ->assertHeader(RequestHeader::RequestId->value, 'totally-random-string');
});

it('only identifies a request when requested', function () {
    $this->withoutMiddleware(IdentifyRequest::class);

    $this
        ->get('/test-request-identification')
        ->assertOk()
        ->assertHeaderMissing(RequestHeader::RequestId->value);
});

it('does not override a request id if already set', function () {
    $this
        ->withHeader(RequestHeader::RequestId->value, 'this is the request id')
        ->get('/test-request-identification')
        ->assertOk()
        ->assertHeader(RequestHeader::RequestId->value, 'this is the request id');
});

it('set the request id on the request', function () {
    Str::createUuidsUsing(fn () => new LazyUuidFromString('totally-random-id'));

    Route::get('/another-test-request', function (Request $request) {
        return $request->header(RequestHeader::RequestId->value);
    })->middleware(IdentifyRequest::class);

    $this
        ->get('/another-test-request')
        ->assertOk()
        ->assertSee('totally-random-id');
});
