<?php

declare(strict_types=1);

use App\Equifax\BeneficialOwner\SaloonRequests\BeneficialOwnerRequest;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Jobs\SubmitBeneficialOwner;
use App\Jobs\SubmitPreviousEnquiry;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Ppsr');

it('can generate company beneficial owner pdf', function () {
    Storage::fake();

    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/beneficial-owner-pdf'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 000 425 865',
        'report_type' => ReportType::CompanyBeneficialOwnership,
        'status' => Status::Pending,
        'form_request' => [
            'acn' => '000425865',
        ],
    ]);

    SubmitBeneficialOwner::dispatch(
        $equifaxReport
    );

    expect($equifaxReport->fresh())
        ->status->toBe(Status::Complete)
        ->equifax_id->toBe('241127-AN0TB-000FM')
        ->description->toBe('ACN: 000 425 865 | OGIS ENGINEERING PTY LTD')
        ->request->not->toBeNull()
        ->response->not->toBeNull();

    Storage::assertExists('equifax/cbo/241127-AN0TB-000FM.pdf');
});

it('fails the status if acn is invalid', function () {
    Storage::fake();
    Bus::fake(SubmitPreviousEnquiry::class);

    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-invalid-acn-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 123 456',
        'report_type' => ReportType::CompanyBeneficialOwnership,
        'status' => Status::Pending,
        'form_request' => [
            'acn' => '123456',
        ],
    ]);

    SubmitBeneficialOwner::dispatch(
        $equifaxReport
    );

    expect(EquifaxReportData::fromModel($equifaxReport->fresh()))
        ->reportType->toBe(ReportType::CompanyBeneficialOwnership)
        ->description->toBe('ACN: 123 456')
        ->status->toBe(Status::Failed)
        ->success->toBeNull()
        ->failure->toBeInstanceOf(FailedEquifaxData::class)
        ->failure->message->toBe('The ACN provided is not a valid ACN.')
        ->failure->code->toBe(Response::HTTP_BAD_REQUEST);

    Storage::assertMissing('equifax/cbo/241127-AN0TB-000FM.pdf');
    Bus::assertNotDispatched(SubmitPreviousEnquiry::class);
});

it('handles error if pdf is not generated', function () {
    Storage::fake();
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-no-pdf-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/previous-enquiry-not-found-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 000 400 000',
        'report_type' => ReportType::CompanyBeneficialOwnership,
        'status' => Status::Pending,
        'form_request' => [
            'acn' => '000400000',
        ],
    ]);

    SubmitBeneficialOwner::dispatch(
        $equifaxReport
    );

    expect(EquifaxReportData::fromModel($equifaxReport->fresh()))
        ->id->toBe($equifaxReport->id)
        ->description->toBe('ACN: 000 400 000')
        ->links->pdf->toBeNull()
        ->status->toBe(Status::Failed)
        ->equifaxId->toBe('241129-AN0TQ-000PB')
        ->reportType->toBe(ReportType::CompanyBeneficialOwnership)
        ->failure->message->toBe('030003: The requested document was not found. Please check your enquiry-id and try again. [241129-AN0TQ-000PB]');

    Storage::assertMissing('equifax/cbo/241129-AN0TQ-000PB.pdf');
});

it('handles error if unauthorized request', function () {
    Bus::fake(SubmitPreviousEnquiry::class);
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-unauthorized-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 000 425 865',
        'report_type' => ReportType::CompanyBeneficialOwnership,
        'status' => Status::Pending,
        'form_request' => [
            'acn' => '000425865',
        ],
    ]);

    SubmitBeneficialOwner::dispatch(
        $equifaxReport
    );

    expect(EquifaxReportData::fromModel($equifaxReport->fresh()))
        ->id->toBe($equifaxReport->id)
        ->description->toBe('ACN: 000 425 865')
        ->links->pdf->toBeNull()
        ->status->toBe(Status::Failed)
        ->reportType->toBe(ReportType::CompanyBeneficialOwnership)
        ->failure->message->toBe('Authentication Failed');

    Bus::assertNotDispatched(SubmitPreviousEnquiry::class);
});

it('display the organisation name if company name is not available', function () {
    Storage::fake();
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-no-company-name-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/previous-enquiry-no-company-name-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'description' => 'ACN: 550 589 047',
        'report_type' => ReportType::CompanyBeneficialOwnership,
        'status' => Status::Pending,
        'form_request' => [
            'acn' => '550589047',
        ],
    ]);

    SubmitBeneficialOwner::dispatch(
        $equifaxReport
    );

    expect($equifaxReport->fresh())
        ->status->toBe(Status::Complete)
        ->equifax_id->toBe('241204-AN0TQ-0007L')
        ->description->toBe('ACN: 550 589 047 | ***TEST DATABASE*** SUPER COMPANY PTY LTD')
        ->request->not->toBeNull()
        ->response->not->toBeNull();

    Storage::assertExists('equifax/cbo/241204-AN0TQ-0007L.pdf');
});

it('does not update the description if associated to an application', function () {
    Storage::fake();
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-no-company-name-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/previous-enquiry-no-company-name-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()
        ->for(Application::factory()->create())
        ->create([
            'description' => 'ACN: 550 589 047',
            'report_type' => ReportType::CompanyBeneficialOwnership,
            'status' => Status::Pending,
            'form_request' => [
                'acn' => '550589047',
            ],
        ]);

    SubmitBeneficialOwner::dispatch(
        $equifaxReport
    );

    expect($equifaxReport->fresh())
        ->status->toBe(Status::Complete)
        ->equifax_id->toBe('241204-AN0TQ-0007L')
        ->description->toBe('ACN: 550 589 047')
        ->request->not->toBeNull()
        ->response->not->toBeNull();

    Storage::assertExists('equifax/cbo/241204-AN0TQ-0007L.pdf');
});
