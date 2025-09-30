<?php

declare(strict_types=1);

use App\Equifax\Controllers\SubmitApplicationPpsrController;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PpsrSoapRequest;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');

    $this->application = Application::factory()
        ->consumerIndividual()
        ->create([
            'owner_user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
        ]);

    $this->purchase = $this->application->purchases->first();
});

describe(SubmitApplicationPpsrController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.equifax-reports.reports.ppsr.create', [
            'application' => $this->application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access to the endpoint if user does not belong to the application', function () {
        Passport::actingAs(User::factory()->active()->withDefaultGroup([
            'settings' => [
                'canUseEquifax' => false,
            ],
        ])->create());

        postJson(
            uri: route('api.v2.equifax-reports.reports.ppsr.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'purchaseId' => $this->purchase->id,
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
            ],
        )->assertForbidden();
    });

    it('prevents access to the endpoint if user does not have equifax access', function () {
        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.ppsr.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'purchaseId' => $this->purchase->id,
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
            ],
        )->assertForbidden();
    });

    it('successfully validates the ppsr report request', function () {
        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.ppsr.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'purchaseId' => null,
                'searchTerm' => null,
                'numberType' => 'incorrect',
                'collateralClass' => 'incorrect',
            ],
        )->assertUnprocessable()
            ->assertJsonValidationErrors([
                'searchTerm',
                'numberType',
                'collateralClass',
            ]);
    });

    it('successfully creates a ppsr report and returns the report data', function () {
        Storage::fake();
        Saloon::fake([
            PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
        ]);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.ppsr.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'purchaseId' => $this->purchase->id,
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
            ],
        )->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->externalId->not->toBeNull()
                    ->status->toBe(Status::Complete->value)
                    ->searchTerm->toBe('test-serial-number')
                    ->collateralClass->toBe(CollateralClass::MotorVehicle->value)
                    ->numberType->toBe(SerialNumberType::MotorVehicleManufacturersNumber->value)
                    ->validateVin->toBeFalse()
                    ->requestedBy->toBe($this->user->name);

                expect($this->application->refresh())
                    ->equifaxReports->count()->toBe(1)
                    ->and($this->application->equifaxReports->first())
                    ->id->toBe($response->json('id'));
            });

        Saloon::assertSent(PpsrSoapRequest::class);
    });

    it('will link an equifax report instance to a purchase', function () {
        Storage::fake();

        Saloon::fake([
            PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
        ]);

        $this->user->defaultGroup->update([
            'settings' => [
                'canUseEquifax' => true,
            ],
        ]);

        Passport::actingAs($this->user);

        postJson(
            uri: route('api.v2.equifax-reports.reports.ppsr.create', [
                'application' => $this->application->guid,
            ]),
            data: [
                'purchaseId' => $this->purchase->id,
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
            ],
        )
            ->assertCreated()
            ->tap(fn (TestResponse $response) => expect($this->purchase->equifaxReports)
                ->toHaveCount(1)
                ->first()
                ->id->toBe($response->json('id'))
            );
    });
});
