<?php

declare(strict_types=1);

use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PpsrRetrieveSearchCertificateRequest;
use App\Jobs\PpsrRetrieveSearchCertificate;
use App\Models\Application\EquifaxReport;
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
        'search_number' => 'test-search-number',
        'file_path' => null,
        'file_size' => null,
    ]);

    $equifaxReport = $ppsrDetail->equifaxReport;

    PpsrRetrieveSearchCertificate::dispatch($ppsrDetail);

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate test-search-cert.pdf";

    expect($ppsrDetail->refresh())
        ->file_path->toBe($filePath)
        ->file_size->toBe('182276')
        ->and($equifaxReport->refresh())
        ->status->toBe(Status::Complete);

    Storage::assertExists($filePath);
});

it('ensures it updates all the related ppsr detail records', function () {
    Saloon::fake([
        PpsrRetrieveSearchCertificateRequest::class => MockResponse::fixture('equifax/ppsr-retrieve-search-cert-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create();

    $ppsrDetail = PpsrDetail::factory()
        ->for($equifaxReport)
        ->create([
            'registration_number' => '00123',
            'search_number' => 'test-search-number',
            'search_certificate_number' => 'test-search-cert',
            'description' => null,
            'file_path' => null,
            'file_size' => null,
            'restriction_detail' => 'Sample description detail',
        ]);

    $ppsrDetail2 = PpsrDetail::factory()
        ->for($equifaxReport)
        ->create([
            'registration_number' => '00456',
            'search_number' => 'test-search-number',
            'search_certificate_number' => 'test-search-cert',
            'description' => null,
            'file_path' => null,
            'file_size' => null,
            'restriction_detail' => 'Sample description detail',
        ]);

    PpsrRetrieveSearchCertificate::dispatch($ppsrDetail);

    $filePath = "equifax/ppsr/{$equifaxReport->id}/PPSR Search Certificate test-search-cert.pdf";

    expect($equifaxReport->refresh()->ppsrDetails->toArray())
        ->toHaveCount(2)
        ->{0}->id->toBe($ppsrDetail->id)
        ->{0}->registration_number->toBe('00123')
        ->{1}->id->toBe($ppsrDetail2->id)
        ->{1}->registration_number->toBe('00456')
        ->{0}->file_path->toBe($filePath)
        ->{1}->file_path->toBe($filePath)
        ->and($equifaxReport)
        ->status->toBe(Status::Complete);

    Storage::assertExists($filePath);
});
