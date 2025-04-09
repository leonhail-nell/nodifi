<?php

declare(strict_types=1);

use App\Enablement\Enums\PolicyProvider;
use App\Enablement\Http\Controllers\UpdatePolicyController;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->application->purchases()->save(
        $this->purchase = Purchase::factory()->insurance()->create([
            'is_financed' => true,
        ])
    );

    $this->data = [
        'type' => Kinds\Purchase::insurance()->value,
        'provider' => PolicyProvider::OnePathGenInsANZ->value,
        'description' => 'This is test insurance',
        'premium' => 7500,
        'isFinanced' => true,
    ];
});

describe(UpdatePolicyController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.applications.enablement.policies.update',
            parameters: [
                'application' => Application::factory()->create()->guid,
                'policy' => Purchase::factory()->create()->id,
            ]
        ))->assertUnauthorized();
    });

    it('updates policy record successfully', function () {
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.update',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $this->purchase->id,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($this->purchase->id)
                    ->type->id->toBe(Kinds\Purchase::insurance()->value)
                    ->description->toBe('This is test insurance')
                    ->provider->toBe(PolicyProvider::OnePathGenInsANZ->value)
                    ->isFinanced->toBeTrue()
                    ->premium->value->toBe('7500.00')
            );
    });

    it('validates numeric request values', function () {
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.update',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $this->purchase->id,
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

    it('updates policy record with given null values', function () {
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.update',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $this->purchase->id,
                ]
            ),
            data: [
                'type' => Kinds\Purchase::insurance()->value,
                'provider' => null,
                'description' => null,
                'premium' => null,
                'isFinanced' => false,
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->type->id->toBe(Kinds\Purchase::insurance()->value)
                    ->description->toBeEmpty()
                    ->provider->toBeEmpty()
                    ->isFinanced->toBeFalse()
                    ->premium->toBeNull();
            });
    });

    it('disallows updating a non-policy purchase record', function () {
        $purchase = $this->application->purchases()->save(
            Purchase::factory()->motorVehicle()->create()
        );
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.update',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $purchase->id,
                ],
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertNotFound();
    });

    it('disallows a provider outside enum', function () {
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.update',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $this->purchase->id,
                ]
            ),
            data: array_merge($this->data, [
                'provider' => 'This is non-enum provider',
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->type->id->toBe(Kinds\Purchase::insurance()->value)
                    ->description->toBe('This is test insurance')
                    ->provider->toBe('This is non-enum provider')
                    ->isFinanced->toBeTrue()
                    ->premium->value->toBe('7500.00');
            });
    });
});
