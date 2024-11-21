<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\SaloonRequests\PpsrSerialNumberRequest;
use App\Jobs\PpsrObtainSearchCertificate;
use App\Jobs\SubmitPpsr;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Ppsr');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.ppsr'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    postJson(route('api.v2.equifax-reports.ppsr'), (new FakePpsrRequest())->all(),
        $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('returns ppsr record correctly', function () {
    Date::setTestNow('2024-05-17 03:00:48');
    Bus::fake(SubmitPpsr::class);

    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
    ]);

    $response = postJson(
        uri: route('api.v2.equifax-reports.ppsr'),
        data: (new FakePpsrRequest(['searchTerm' => 'test-serial-number']))->all(),
        headers: $this->authenticateAs($this->user)
    )->assertCreated();

    expect(Arr::except(
        $body = $response->json(), ['id']
    ))
        ->toMatchSnapshot()
        ->and($body)
        ->id->toBe($body['id'])
        ->description->toBe('Serial: MotorVehicle, MotorVehicleManufacturersNumber, test-serial-number')
        ->reportType->toBe(ReportType::PpsrSearch->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitPpsr $job) use ($body) {
        return $job->report->id === $body['id']
        && $job->report->description === 'Serial: MotorVehicle, MotorVehicleManufacturersNumber, test-serial-number';
    });
});

it('stores pdf and updates ppsr detail resource', function () {
    Storage::fake();
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create();

    SubmitPpsr::dispatch(
        $equifaxReport,
        new PpsrSerialNumberRequest(
            SerialNumberBodyData::fromPpsrFormRequest(
                new FakePpsrRequest(['searchTerm' => 'test-serial-number'])
            ),
            $equifaxReport
        )
    );

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate 1784300956400001.pdf";

    expect($equifaxReport->ppsrDetails->first())
        ->file_path->toBe($filePath)
        ->file_size->toBe('182270')
        ->and($equifaxReport->refresh())
        ->status->toBe(Status::Complete);

    Storage::assertExists($filePath);
});

it('dispatches obtain search certificate job if search cert file is not available', function () {
    Bus::fake(PpsrObtainSearchCertificate::class);
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-serial-number-response-without-search-cert'),
    ]);

    $response = postJson(
        uri: route('api.v2.equifax-reports.ppsr'),
        data: (new FakePpsrRequest([
            'searchTerm' => 'test-serial-number',
        ]))->all(),
        headers: $this->authenticateAs($this->user)
    )
        ->assertCreated()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(EquifaxReportData::class)
                ->and($body = $response->json())
                ->description->toBe('Serial: MotorVehicle, MotorVehicleManufacturersNumber, test-serial-number')
                ->reportType->toBe(ReportType::PpsrSearch->value)
                ->success->toBeNull();
        });

    Bus::assertDispatched(function (PpsrObtainSearchCertificate $job) use ($response) {
        return $job->ppsrDetail->equifaxReport->id === $response->json()['id'];
    });
});

it('requires fields if search method is serial number', function () {
    Bus::fake(SubmitPpsr::class);

    $response = postJson(
        uri: route('api.v2.equifax-reports.ppsr'),
        data: (new FakePpsrRequest([
            'searchTerm' => 'test-serial-number',
            'searchMethod' => SearchMethod::SerialNumber->value,
            'numberType' => '',
            'collateralClass' => '',
            'validateVIN' => '',
        ]))->all(),
        headers: $this->authenticateAs($this->user)
    )->assertUnprocessable();

    expect(array_keys($response->json('errors')))->toMatchArray([
        'validateVIN',
        'numberType',
        'collateralClass',
    ]);

    Bus::assertNotDispatched(SubmitPpsr::class);
});

it('handles multiple registration numbers', function () {
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/ppsr-multiple-registration-number-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create();

    SubmitPpsr::dispatch(
        $equifaxReport,
        new PpsrSerialNumberRequest(
            SerialNumberBodyData::fromPpsrFormRequest(
                new FakePpsrRequest([
                    'searchTerm' => 'JDAG100S000732580',
                    'searchMethod' => SearchMethod::SerialNumber->value,
                    'numberType' => SerialNumberType::Vin->value,
                    'collateralClass' => CollateralClass::MotorVehicle->value,
                    'validateVIN' => true,
                ])
            ),
            $equifaxReport
        )
    );

    expect($equifaxReport->refresh()->ppsrDetails->toArray())
        ->toHaveCount(3)
        ->{0}->registration_number->toBe('201811070000348')
        ->{1}->registration_number->toBe('202208010001856')
        ->{2}->registration_number->toBe('202208010001887')
        ->and($equifaxReport)
        ->status->toBe(Status::Complete);
});

it('it handles single registration number', function () {
    Saloon::fake([
        PpsrSerialNumberRequest::class => MockResponse::fixture('equifax/single-registration-number'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create();

    SubmitPpsr::dispatch(
        $equifaxReport,
        new PpsrSerialNumberRequest(
            SerialNumberBodyData::fromPpsrFormRequest(
                new FakePpsrRequest([
                    'searchTerm' => '123123123',
                    'searchMethod' => SearchMethod::SerialNumber->value,
                    'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                    'collateralClass' => CollateralClass::MotorVehicle->value,
                    'validateVIN' => false,
                ])
            ),
            $equifaxReport
        )
    );

    expect($equifaxReport->ppsrDetails)
        ->toHaveCount(1)
        ->and($equifaxReport->fresh())
        ->status->toBe(Status::Complete);
});
