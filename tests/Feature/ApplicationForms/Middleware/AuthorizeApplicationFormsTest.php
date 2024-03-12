<?php

declare(strict_types=1);

use App\ApplicationForms\Middleware\AuthorizeApplicationForms;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\json;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe(AuthorizeApplicationForms::class, function () {
    it('fails if used incorrectly', function () {
        withoutExceptionHandling();

        Route::get('/test', fn () => 'hello, world!')->middleware([
            AuthorizeApplicationForms::class,
        ]);

        getJson(
            uri: '/test',
            headers: $this->authenticateAs($this->resolveActor('user'))
        );
    })->throws(RuntimeException::class);

    it('authorises an endpoint', function (string $method, string $ownedBy, string $actor, int $status) {
        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor($ownedBy)->id,
        ]);

        Route::{$method}('/test/{application:guid}', fn (Application $application) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeApplicationForms::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$application->guid,
            headers: $this->authenticateAs($this->resolveActor($actor))
        )
            ->assertStatus($status);
    })->with([
        'GET owned' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'GET not owned' => [
            'method' => Request::METHOD_GET,
            'ownedBy' => 'group_app_manager',
            'actor' => 'user',
            'status' => 403,
        ],
        'POST owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'POST not owned' => [
            'method' => Request::METHOD_POST,
            'ownedBy' => 'group_app_manager',
            'actor' => 'user',
            'status' => 403,
        ],
        'PATCH owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'PATCH not owned' => [
            'method' => Request::METHOD_PATCH,
            'ownedBy' => 'admin',
            'actor' => 'user',
            'status' => 403,
        ],
        'DELETE owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'user',
            'actor' => 'user',
            'status' => 200,
        ],
        'DELETE not owned' => [
            'method' => Request::METHOD_DELETE,
            'ownedBy' => 'group_app_manager',
            'actor' => 'user',
            'status' => 403,
        ],
    ]);
});
