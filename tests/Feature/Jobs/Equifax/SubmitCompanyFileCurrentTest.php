<?php

declare(strict_types=1);

use App\Documents\Enums\PdfGenerator;
use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksPdfGenerator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksPdfGenerator::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('can request company file current to Equifax successfully', function () {
    Storage::fake();
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-response'),
    ]);
    $this->mockPdfGeneratorWithNoContent(PdfGenerator::Gotenberg);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 600819609',
        'report_type' => ReportType::CompanyFileCurrent,
        'status' => Status::Pending,
    ]);

    $formRequest = CompanyFileCurrentFormRequest::create('/', 'POST', [
        'acn' => '600819609',
    ]);

    SubmitCompanyFileCurrent::dispatch(
        $equifaxReport,
        CompanyFileCurrentData::fromRequest($formRequest)
    );

    expect($equifaxReport->fresh())
        ->status->toBe(Status::Complete)
        ->equifax_id->toBe('241202-E6E48-60576')
        ->description->toBe('ACN: 600819609 | ***TEST DATABASE*** RAILESH CHIEF CATALYST OPERATOR PTY. LTD.')
        ->request->not->toBeNull()
        ->response->not->toBeNull();

    Storage::assertExists(sprintf(
        'equifax/cfc/%s/%s.pdf',
        $equifaxReport->fresh()->equifax_id,
        'Company File Current of 600819609'
    ));
});

it('fails the status if acn is invalid', function () {
    Storage::fake();
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-invalid-acn-response'),
    ]);
    $this->mockPdfGeneratorWithNoContent(PdfGenerator::Gotenberg);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 123 456',
        'report_type' => ReportType::CompanyFileCurrent,
        'status' => Status::Pending,
    ]);

    $formRequest = CompanyFileCurrentFormRequest::create('/', 'POST', [
        'acn' => '123456',
    ]);

    SubmitCompanyFileCurrent::dispatch(
        $equifaxReport,
        CompanyFileCurrentData::fromRequest($formRequest)
    );

    expect(EquifaxReportData::fromModel($equifaxReport->fresh()))
        ->reportType->toBe(ReportType::CompanyFileCurrent)
        ->description->toBe('ACN: 123 456')
        ->status->toBe(Status::Failed)
        ->success->toBeNull()
        ->failure->toBeInstanceOf(FailedEquifaxData::class)
        ->failure->message->toBe('Failed to obtain ASIC extract')
        ->failure->code->toBe(Response::HTTP_BAD_REQUEST);

    Storage::assertMissing(sprintf(
        'equifax/cfc/%s/%s.pdf',
        $equifaxReport->fresh()->equifax_id,
        'Company File Current of 123456'
    ));
});

it('handles error if unauthorized request', function () {
    Storage::fake();
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-unauthorized-response'),
    ]);
    $this->mockPdfGeneratorWithNoContent(PdfGenerator::Gotenberg);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 000 425 865',
        'report_type' => ReportType::CompanyFileCurrent,
        'status' => Status::Pending,
    ]);

    $formRequest = CompanyFileCurrentFormRequest::create('/', 'POST', [
        'acn' => '000425865',
    ]);

    SubmitCompanyFileCurrent::dispatch(
        $equifaxReport,
        CompanyFileCurrentData::fromRequest($formRequest)
    );

    expect(EquifaxReportData::fromModel($equifaxReport->fresh()))
        ->id->toBe($equifaxReport->id)
        ->description->toBe('ACN: 000 425 865')
        ->links->pdf->toBeNull()
        ->status->toBe(Status::Failed)
        ->reportType->toBe(ReportType::CompanyFileCurrent)
        ->failure->message->toBe('Authentication Failed');

    Storage::assertMissing(sprintf(
        'equifax/cfc/%s/%s.pdf',
        $equifaxReport->fresh()->equifax_id,
        'Company File Current of 123456'
    ));
});
