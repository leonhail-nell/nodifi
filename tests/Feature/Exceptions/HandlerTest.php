<?php

declare(strict_types=1);

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class
);

it('returns the standard laravel payload for api requests', function (string $environment) {
    config(['app.env' => $environment]);

    Route::get('/test', function () {
        throw ValidationException::withMessages([
            'foo' => ['bar', 'bar2'],
            'baz' => 'boo',
        ]);
    })->middleware('api')->name('test');

    getJson('/test')
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJson([
            'message' => 'bar (and 2 more errors)',
            'errors' => [
                'foo' => [
                    'bar',
                    'bar2',
                ],
                'baz' => [
                    'boo',
                ],
            ],
        ]);
})->with('environments');

it('returns json-api response for json-api routes in all environments', function (string $environment) {
    Passport::actingAs($this->resolveActor('admin'));

    config(['app.env' => $environment]);

    $this
        ->withResourceType('users')
        ->doCreate([
            'type' => 'users',
            'attributes' => [
                'first_name' => 'foo',
            ],
        ])
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonStructure([
            'errors' => [
                '*' => [
                    'status',
                    'title',
                    'detail',
                    'source',
                ],
            ],
        ]);
})->with('environments');

dataset('environments', [
    'production',
    'local',
    'dev',
    'testing',
    'staging',
]);
