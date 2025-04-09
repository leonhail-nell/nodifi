<?php

declare(strict_types=1);

use App\Enablement\Enums\PolicyProvider;
use App\Enablement\Http\Controllers\GetPolicyController;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->purchase = $this->application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );
});

describe(GetPolicyController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.enablement.policies.show', [
            'application' => $this->application->guid,
            'policy' => $this->purchase->id,
        ]))->assertUnauthorized();
    });

    it('shows policy record successfully', function () {
        getJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.show',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $this->purchase->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($this->purchase->id)
                    ->type->id->toBe(Kinds\Purchase::insurance()->value)
                    ->description->toBe('This is test insurance')
                    ->provider->toBe(PolicyProvider::OnePathGenInsANZ->value)
                    ->isFinanced->toBeTrue()
                    ->premium->value->toBe('5000.00')
            );
    });

    it('shows policy record with null values', function () {
        $this->purchase->update([
            'description' => null,
            'vendor_name' => null,
            'provider' => null,
            'is_financed' => false,
            'purchase_price' => null,
        ]);

        getJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.show',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $this->purchase->fresh()->id,
                ]
            ),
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

    it('disallows getting a non-policy purchase record', function () {
        $purchase = $this->application->purchases()->save(
            Purchase::factory()->motorVehicle()->create()
        );
        getJson(
            uri: route(
                name: 'api.v2.applications.enablement.policies.show',
                parameters: [
                    'application' => $this->application->guid,
                    'policy' => $purchase->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertNotFound();
    });
});
