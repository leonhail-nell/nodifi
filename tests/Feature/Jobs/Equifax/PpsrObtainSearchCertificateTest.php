<?php

declare(strict_types=1);

use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PpsrObtainSearchCertificateRequest;
use App\Jobs\PpsrObtainSearchCertificate;
use App\Jobs\PpsrRetrieveSearchCertificate;
use App\Models\Application\PpsrDetail;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Ppsr');

it('can obtain search certificate', function () {
    Saloon::fake([
        PpsrObtainSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-obtain-search-cert-response'),
    ]);

    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_number' => 'test-search-number',
    ]);

    $equifaxReport = $ppsrDetail->equifaxReport;

    PpsrObtainSearchCertificate::dispatch($ppsrDetail);

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate test-search-number0004.pdf";

    expect($ppsrDetail->refresh())
        ->file_path->toBe($filePath)
        ->file_size->toBe('10MB')
        ->and($equifaxReport->refresh())
        ->status->toBe(Status::Complete);

    Storage::assertExists($filePath);
});

it('dispatches retrieve search certificate job if search cert file is not available', function () {
    Bus::fake(PpsrRetrieveSearchCertificate::class);
    Saloon::fake([
        PpsrObtainSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-obtain-search-cert-response-without-search-cert'),
    ]);

    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_number' => 'test-search-number',
    ]);

    PpsrObtainSearchCertificate::dispatch($ppsrDetail);

    Bus::assertDispatched(function (PpsrRetrieveSearchCertificate $job) use ($ppsrDetail) {
        return $job->ppsrDetail->id === $ppsrDetail->id;
    });
});
