<?php

declare(strict_types=1);

use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PpsrObtainSearchCertificateRequest;
use App\Jobs\PpsrObtainSearchCertificate;
use App\Jobs\PpsrRetrieveSearchCertificate;
use App\Models\Application\EquifaxReport;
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
        'file_path' => null,
        'file_size' => null,
    ]);

    $equifaxReport = $ppsrDetail->equifaxReport;

    PpsrObtainSearchCertificate::dispatch($ppsrDetail);

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate test-search-number0004.pdf";

    expect($ppsrDetail->refresh())
        ->file_path->toBe($filePath)
        ->formatted_file_size->toBe('0.20 MB')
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
        'search_certificate_number' => null,
    ]);

    PpsrObtainSearchCertificate::dispatch($ppsrDetail);

    Bus::assertDispatched(function (PpsrRetrieveSearchCertificate $job) use ($ppsrDetail) {
        return $job->ppsrDetail->id === $ppsrDetail->id &&
        $job->ppsrDetail->search_certificate_number !== null;
    });
});

it('ensures it updates all the related ppsr detail records', function () {
    Saloon::fake([
        PpsrObtainSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-obtain-search-cert-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create();

    $ppsrDetail = PpsrDetail::factory()
        ->for($equifaxReport)
        ->create([
            'registration_number' => '0000222221',
            'search_number' => 'test-search-number',
            'search_certificate_number' => null,
            'description' => null,
            'file_path' => null,
            'file_size' => null,
            'restriction_detail' => 'Sample description detail',
        ]);

    $ppsrDetail2 = PpsrDetail::factory()
        ->for($equifaxReport)
        ->create([
            'registration_number' => '0000222222',
            'search_number' => 'test-search-number',
            'search_certificate_number' => null,
            'description' => null,
            'file_path' => null,
            'file_size' => null,
            'restriction_detail' => 'Sample description detail',
        ]);

    PpsrObtainSearchCertificate::dispatch($ppsrDetail);

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate test-search-number0004.pdf";

    expect($equifaxReport->refresh()->ppsrDetails->toArray())
        ->toHaveCount(2)
        ->{0}->id->toBe($ppsrDetail->id)
        ->{0}->registration_number->toBe('0000222221')
        ->{1}->id->toBe($ppsrDetail2->id)
        ->{1}->registration_number->toBe('0000222222')
        ->{0}->file_path->toBe($filePath)
        ->{1}->file_path->toBe($filePath)
        ->and($equifaxReport)
        ->status->toBe(Status::Complete);

    Storage::assertExists($filePath);
});
