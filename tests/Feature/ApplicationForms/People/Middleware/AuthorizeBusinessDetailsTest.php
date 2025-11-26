<?php

declare(strict_types=1);

use App\ApplicationForms\People\Middleware\AuthorizeBusinessDetails;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\json;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe(AuthorizeBusinessDetails::class, function () {
    beforeEach(function () {
        $this->actor = $this->resolveActor('user');
    });

    it('fails if used incorrectly', function () {
        withoutExceptionHandling();

        Route::get('/test', fn () => 'hello, world!')->middleware([
            AuthorizeBusinessDetails::class,
        ]);

        getJson(
            uri: '/test',
            headers: $this->authenticateAsActor(),
        );
    })->throws(RuntimeException::class, 'No person in context!');

    it('fails if person is not a sole trader', function (string $method) {
        $application = Application::factory()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $person = Person::factory()
            ->for($application)
            ->create([
                'is_sole_trader' => false,
            ]);

        Route::{$method}('/test/{person:id}', fn (Person $person) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeBusinessDetails::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$person->id,
            headers: $this->authenticateAsActor(),
        )
            ->assertStatus(422)
            ->assertJsonValidationErrors(['person']);
    })->with([
        'GET' => ['method' => Request::METHOD_GET],
        'POST' => ['method' => Request::METHOD_POST],
        'PATCH' => ['method' => Request::METHOD_PATCH],
        'DELETE' => ['method' => Request::METHOD_DELETE],
    ]);

    it('authorises an endpoint when person is a sole trader', function (string $method) {
        $application = Application::factory()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $person = Person::factory()
            ->for($application)
            ->create([
                'is_sole_trader' => true,
            ]);

        Route::{$method}('/test/{person:id}', fn (Person $person) => 'hello, world!')->middleware([
            'api',
            'auth:mycrm,api',
            AuthorizeBusinessDetails::class,
        ]);

        json(
            method: $method,
            uri: '/test/'.$person->id,
            headers: $this->authenticateAsActor(),
        )
            ->assertStatus(200);
    })->with([
        'GET' => ['method' => Request::METHOD_GET],
        'POST' => ['method' => Request::METHOD_POST],
        'PATCH' => ['method' => Request::METHOD_PATCH],
        'DELETE' => ['method' => Request::METHOD_DELETE],
    ]);
});
