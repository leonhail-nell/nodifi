<?php

declare(strict_types=1);

use App\Enablement\Enums\PolicyProvider;
use App\Enablement\Http\Controllers\CreatePolicyController;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->data = [
        'type' => Kinds\Purchase::insurance()->value,
        'provider' => PolicyProvider::OnePathGenInsANZ->value,
        'description' => 'This is test insurance',
        'premium' => 7500,
        'isFinanced' => false,
    ];
});

describe(CreatePolicyController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route(
            name: 'api.v2.applications.enablement.policies.store',
            parameters: [
                'application' => Application::factory()->create()->guid,
            ]
        ))->assertUnauthorized();
    });

    it('creates policy record successfully', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->not->toBeNull()
                    ->type->id->toBe(Kinds\Purchase::insurance()->value)
                    ->description->toBe('This is test insurance')
                    ->provider->toBe(PolicyProvider::OnePathGenInsANZ->value)
                    ->isFinanced->toBeFalse()
                    ->premium->value->toBe('7500.00')
            );
    });

    it('validates numeric request values', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: array_merge($this->data, [
                'premium' => 'this is a string',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertUnprocessable()
            ->assertValidationFields(
                'premium',
            );
    });

    it('creates a policy record with given null values', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: [
                'type' => Kinds\Purchase::warranty()->value,
                'provider' => null,
                'description' => null,
                'premium' => null,
                'isFinanced' => false,
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->type->id->toBe(Kinds\Purchase::warranty()->value)
                    ->description->toBeEmpty()
                    ->provider->toBeEmpty()
                    ->isFinanced->toBeFalse()
                    ->premium->toBeNull();
            });
    });

    it('should not create a purchase address record', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(function (TestResponse $response) {
                expect(Purchase::find($response->json()['id'])->address)->toBeNull();
            });
    });

    it('disallows creating a non-policy purchase record', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: array_merge($this->data, [
                'type' => Kinds\Purchase::motorVehicle()->value,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertUnprocessable()
            ->assertValidationFields('type');
    });

    it('allows a provider outside of the enum', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: array_merge($this->data, [
                'provider' => 'This is non-enum provider',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->type->id->toBe(Kinds\Purchase::insurance()->value)
                    ->description->toBe('This is test insurance')
                    ->provider->toBe('This is non-enum provider')
                    ->isFinanced->toBeFalse()
                    ->premium->value->toBe('7500.00');
            });
    });
});
