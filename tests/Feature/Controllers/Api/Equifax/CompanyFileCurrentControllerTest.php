<?php

declare(strict_types=1);

use App\Documents\Enums\PdfGenerator;
use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyData;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OfficerData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OrganisationData;
use App\Equifax\CompanyFileCurrent\Data\Responses\RegistrySummaryData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ShareStructureData;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;
use App\Equifax\Data\EquifaxReportData;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\State;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;

use Saloon\Laravel\Facades\Saloon;
use Spatie\LaravelData\DataCollection;
use Tests\Concerns\MocksPdfGenerator;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class, MocksPdfGenerator::class)
    ->group('Equifax');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.company-file-current'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '000425865',
    ], $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('dispatches the submit company file current job', function () {
    Bus::fake(SubmitCompanyFileCurrent::class);

    $response = postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '000425865',
    ], $this->authenticateAs($this->user)
    )->assertCreated();

    expect($body = $response->json())
        ->id->not->toBeNull()
        ->description->toBe('ACN: 000 425 865')
        ->reportType->toBe(ReportType::CompanyFileCurrent->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitCompanyFileCurrent $job) use ($body) {
        return $job->report->id === $body['id'];
    });
});

it('validates acn in the request', function () {
    Bus::fake(SubmitCompanyFileCurrent::class);

    $response = postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '123456789',
    ],
        $this->authenticateAs($this->user)
    )->assertUnprocessable();

    Bus::assertNotDispatched(SubmitCompanyFileCurrent::class);
});

it('returns company file current data correctly', function () {
    Date::setTestNow('2024-12-04 03:00:48');
    Storage::fake();
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-response'),
    ]);

    $this->mockPdfGeneratorWithNoContent(PdfGenerator::Gotenberg);

    postJson(route('api.v2.equifax-reports.company-file-current'), [
        'acn' => '600819609',
    ], $this->authenticateAs($this->user))->assertCreated();

    $equifaxReport = EquifaxReport::firstWhere('description',
        'ACN: 600 819 609 | ***TEST DATABASE*** RAILESH CHIEF CATALYST OPERATOR PTY. LTD.'
    );

    expect($dto = EquifaxReportData::fromModel($equifaxReport)->success)
        ->toBeInstanceOf(CompanyFileCurrentData::class)
        ->equifaxId->toBe('241202-E6E48-60576')
        ->searchDate->toDateString()->toBe('2024-07-16')
        ->registrySummary->toBeInstanceOf(RegistrySummaryData::class)
        ->company->toBeInstanceOf(CompanyData::class)
        ->company->name->toBe('***TEST DATABASE*** RAILESH CHIEF CATALYST OPERATOR PTY. LTD.')
        ->company->state->toBe(State::Queensland)
        ->organisation->toBeInstanceOf(OrganisationData::class)
        ->organisation->documentNumber->toBe('326166131')
        ->organisation->startDate->toDateString()->toBe('2022-10-14')
        ->organisation->name->toBe('RAILESH CHIEF CATALYST OPERATOR PTY. LTD.')
        ->addresses->toBeInstanceOf(DataCollection::class)
        ->addresses->first()->toBeInstanceOf(AddressData::class)
        ->addresses->last()->toBeInstanceOf(AddressData::class)
        ->addresses->toHaveCount(2)
        ->officers->toBeInstanceOf(DataCollection::class)
        ->officers->toHaveCount(5)
        ->and($dto->officers->values()[0])
        ->toBeInstanceOf(OfficerData::class)
        ->name->toBe('NORMA ZACHARIAH RATNASYN')
        ->role->toBe('Director')
        ->and($dto->officers->values()[1])
        ->toBeInstanceOf(OfficerData::class)
        ->name->toBe('OLGA HARRY BATTERHAMSYN')
        ->role->toBe('Director')
        ->and($dto->officers->values()[2])
        ->toBeInstanceOf(OfficerData::class)
        ->name->toBe('TOHME  LEVACICSYN')
        ->role->toBe('Director')
        ->and($dto->officers->values()[3])
        ->toBeInstanceOf(OfficerData::class)
        ->name->toBe('NORMA ZACHARIAH RATNASYN')
        ->role->toBe('Secretary')
        ->and($dto->officers->values()[4])
        ->toBeInstanceOf(OfficerData::class)
        ->name->toBe('OLGA HARRY BATTERHAMSYN')
        ->role->toBe('Secretary')
        ->and($dto->shareStructure)
        ->toBeInstanceOf(ShareStructureData::class)
        ->type->toBe('current')
        ->class->toBe('BANANA')
        ->shares->toBe('30')
        ->totalAmountPaid->toDecimal()->toBe('10.00')
        ->totalAmountDue->toDecimal()->toBe('0.00');

    expect($equifaxReport)
        ->equifax_id->toBe('241202-E6E48-60576')
        ->report_type->toBe(ReportType::CompanyFileCurrent)
        ->status->toBe(Status::Complete)
        ->response->not->toBeNull();

    Storage::assertExists(sprintf(
        'equifax/cfc/%s/%s.pdf',
        $equifaxReport->equifax_id,
        'Company File Current of 600819609'
    ));
});
