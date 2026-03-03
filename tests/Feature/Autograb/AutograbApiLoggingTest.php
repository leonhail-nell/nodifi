<?php

declare(strict_types=1);

use App\Autograb\Enums\AutograbRequestType;
use App\Autograb\Http\Controllers\GetVehicleByRegoController;
use App\Autograb\Http\Controllers\GetVehicleByVinController;
use App\Autograb\Http\Controllers\GetVehicleController;
use App\Autograb\Http\Controllers\GetVehiclePhotosController;
use App\Autograb\Http\Controllers\PredictValuationController;
use App\Autograb\Models\AutograbApiLog;
use App\Autograb\Requests\GetVehicleByRegoRequest;
use App\Autograb\Requests\GetVehicleByVinRequest;
use App\Autograb\Requests\GetVehiclePhotosRequest;
use App\Autograb\Requests\GetVehicleRequest;
use App\Autograb\Requests\ValuationPredictRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
});

describe(PredictValuationController::class, function () {
    it('logs a successful valuation call', function () {
        Saloon::fake([
            ValuationPredictRequest::class => MockResponse::fixture('autograb/valuation-predict'),
        ]);

        $this
            ->postJson(route('api.v2.autograb.valuation'), [
                'vehicle_id' => '5655899674771456',
                'kms' => 85000,
            ], $this->authenticateAsActor())
            ->assertSuccessful();

        $log = AutograbApiLog::latest('id')->first();

        expect($log)
            ->not->toBeNull()
            ->and($log->type)->toBe(AutograbRequestType::Valuation)
            ->and($log->user_id)->toBe((string) $this->actor->id)
            ->and($log->request_data)->toMatchArray([
                'vehicle_id' => '5655899674771456',
                'kms' => 85000,
            ])
            ->and($log->response_data)->toMatchArray([
                'prediction' => [
                    'id' => 'val_abc123',
                    'vehicle_id' => '5655899674771456',
                    'kms' => 85000,
                    'price' => 32500.0,
                    'score' => 0.92,
                    'retail_price' => 35000.0,
                    'trade_price' => 30000.0,
                    'adjustment' => null,
                ],
                'rrp' => 65000.0,
                'success' => true,
            ]);
    });
});

describe(GetVehicleController::class, function () {
    it('logs a vehicle detail lookup', function () {
        Saloon::fake([
            GetVehicleRequest::class => MockResponse::fixture('autograb/get-vehicle'),
        ]);

        $this
            ->getJson(
                route('api.v2.autograb.vehicle', ['vehicleId' => '5655899674771456']),
                $this->authenticateAsActor(),
            )
            ->assertSuccessful();

        $log = AutograbApiLog::latest('id')->first();

        expect($log)
            ->not->toBeNull()
            ->and($log->type)->toBe(AutograbRequestType::VehicleDetail)
            ->and($log->user_id)->toBe((string) $this->actor->id)
            ->and($log->request_data)->toBe(['vehicle_id' => '5655899674771456']);
    });
});

describe(GetVehicleByVinController::class, function () {
    it('logs a VIN lookup', function () {
        Saloon::fake([
            GetVehicleByVinRequest::class => MockResponse::fixture('autograb/get-vehicle-by-vin'),
        ]);

        $this
            ->getJson(
                route('api.v2.autograb.vin', ['vin' => '5YJ3E1EA1MF000001']),
                $this->authenticateAsActor(),
            )
            ->assertSuccessful();

        $log = AutograbApiLog::latest('id')->first();

        expect($log)
            ->not->toBeNull()
            ->and($log->type)->toBe(AutograbRequestType::VehicleDetail)
            ->and($log->user_id)->toBe((string) $this->actor->id)
            ->and($log->request_data)->toBe(['vin' => '5YJ3E1EA1MF000001']);
    });
});

describe(GetVehicleByRegoController::class, function () {
    it('logs a rego lookup', function () {
        Saloon::fake([
            GetVehicleByRegoRequest::class => MockResponse::fixture('autograb/get-vehicle-by-rego'),
        ]);

        $this
            ->getJson(
                route('api.v2.autograb.rego', ['rego' => 'ABC123', 'state' => 'NSW']),
                $this->authenticateAsActor(),
            )
            ->assertSuccessful();

        $log = AutograbApiLog::latest('id')->first();

        expect($log)
            ->not->toBeNull()
            ->and($log->type)->toBe(AutograbRequestType::VehicleDetail)
            ->and($log->user_id)->toBe((string) $this->actor->id)
            ->and($log->request_data)->toBe(['rego' => 'ABC123', 'state' => 'NSW']);
    });
});

describe(GetVehiclePhotosController::class, function () {
    it('logs a photo lookup', function () {
        Saloon::fake([
            GetVehiclePhotosRequest::class => MockResponse::fixture('autograb/get-vehicle-photos'),
        ]);

        $this
            ->getJson(
                route('api.v2.autograb.vehicle.photos', ['vehicleId' => '5655899674771456']),
                $this->authenticateAsActor(),
            )
            ->assertSuccessful();

        $log = AutograbApiLog::latest('id')->first();

        expect($log)
            ->not->toBeNull()
            ->and($log->type)->toBe(AutograbRequestType::VehiclePhoto)
            ->and($log->user_id)->toBe((string) $this->actor->id)
            ->and($log->request_data)->toBe(['vehicle_id' => '5655899674771456']);
    });
});
