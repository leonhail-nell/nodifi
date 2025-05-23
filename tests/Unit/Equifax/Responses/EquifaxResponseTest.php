<?php

declare(strict_types=1);

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\SaloonRequests\PpsrSoapRequest;
use App\Models\Application\EquifaxReport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Responses');

it('can fetch the transaction reference id from ppsr response', function () {
    Saloon::fake([
        PpsrSoapRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
    ]);

    $report = EquifaxReport::factory()
        ->for($user = $this->resolveActor('group_app_manager'))
        ->for($user->defaultGroup)
        ->create([
            'id' => 123,
            'form_request' => [
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'searchMethod' => SearchMethod::SerialNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
                'validateVIN' => false,
            ],
        ]);

    $request = new PpsrSoapRequest(
        SerialNumberBodyData::fromEquifaxReport($report),
        $report->id,
        $user
    );
    expect($request->send()->transactionReferenceId())->toBe('240521-239D0-0DC4A');
});
