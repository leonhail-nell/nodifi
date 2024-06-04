<?php

declare(strict_types=1);

use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PpsrRetrieveSearchCertificateRequest;
use App\Jobs\PpsrRetrieveSearchCertificate;
use App\Models\Application\PpsrDetail;
use Illuminate\Support\Facades\Storage;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Ppsr');

it('can retrieve search certificate', function () {
    Saloon::fake([
        PpsrRetrieveSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-retrieve-search-cert-response'),
    ]);

    $ppsrDetail = PpsrDetail::factory()->withEquifaxReport()->create([
        'search_certificate_number' => 'test-search-cert',
    ]);

    $equifaxReport = $ppsrDetail->equifaxReport;

    PpsrRetrieveSearchCertificate::dispatch($ppsrDetail);

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate test-search-cert.pdf";

    expect($ppsrDetail->refresh())
        ->file_path->toBe($filePath)
        ->file_size->toBe('10MB')
        ->and($equifaxReport->refresh())
        ->status->toBe(Status::Complete);

    Storage::assertExists($filePath);
});
