<?php

declare(strict_types=1);

use App\Documents\Enums\PdfGenerator;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;

use Saloon\Laravel\Facades\Saloon;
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

    expect($equifaxReport)
        ->equifax_id->toBe('241202-E6E48-60576')
        ->report_type->toBe(ReportType::CompanyFileCurrent)
        ->status->toBe(Status::Complete)
        ->response->not->toBeNull()
        ->pdf_path->toBe('equifax/cfc/241202-E6E48-60576/Company File Current of 600819609.pdf');

    Storage::assertExists(sprintf(
        'equifax/cfc/%s/%s.pdf',
        $equifaxReport->equifax_id,
        'Company File Current of 600819609'
    ));
});
