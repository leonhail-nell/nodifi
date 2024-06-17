<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\Responses\PpsrDetailData;
use App\Models\Application\EquifaxReport;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('correctly maps ppsr details with or without search certificate', function () {
    $equifax = EquifaxReport::factory()->create();

    PpsrDetail::factory()
        ->for($equifax)
        ->create([
            'registration_number' => null,
            'search_number' => '0000123456',
            'search_certificate_number' => '0000123456',
            'description' => 'Search Certificate',
            'file_path' => '/s3/ppsr-detail-certificate-pdf.pdf',
            'restriction_detail' => 'Sample description detail',
        ]);

    PpsrDetail::factory()
        ->for($equifax)
        ->create([
            'registration_number' => '0000222222',
            'search_number' => '0000123456',
            'search_certificate_number' => '0000123456',
            'description' => 'Attachment',
            'file_path' => '/s3/ppsr-detail-certificate-pdf.pdf',
            'restriction_detail' => 'Sample description detail',
        ]);

    PpsrDetail::factory()
        ->for($equifax)
        ->create([
            'registration_number' => '0000222223',
            'search_number' => null,
            'search_certificate_number' => null,
            'description' => null,
            'file_path' => null,
            'file_size' => null,
            'restriction_detail' => null,
        ]);

    expect($dto = PpsrDetailData::from($equifax))
        ->toMatchSnapshot()
        ->and($dto)
        ->ppsrAttachments->toBeInstanceOf(DataCollection::class)
        ->each(function ($detail) {
            return expect($detail->value)
                ->toHaveKeys([
                    'registrationNumber',
                    'restrictionDetail',
                    'link',
                    'fileSize',
                    'fileName',
                    'description',
                ]);
        });
});

it('returns search certificate even if there is no registration result', function () {
    PpsrDetail::factory()
        ->for($equifax = EquifaxReport::factory()->create())
        ->create([
            'registration_number' => null,
            'search_number' => '0000123456',
            'search_certificate_number' => '0000123456',
            'description' => 'Search Certificate',
            'file_path' => '/s3/ppsr-detail-certificate-pdf.pdf',
            'restriction_detail' => 'Sample description detail',
        ]);

    expect($dto = PpsrDetailData::from($equifax))
        ->toMatchSnapshot()
        ->and($dto)
        ->ppsrAttachments->toBeInstanceOf(DataCollection::class)
        ->each(function ($detail) {
            return expect($detail->value)
                ->toHaveKeys([
                    'registrationNumber',
                    'restrictionDetail',
                    'link',
                    'fileSize',
                    'fileName',
                    'description',
                ])
                ->registrationNumber->toBeEmpty();
        });
});

it('returns empty if no related ppsr detail', function () {
    expect(PpsrDetailData::from(EquifaxReport::factory()->create()))
        ->ppsrAttachments
        ->toBeInstanceOf(DataCollection::class)
        ->toBeEmpty();
});

it('returns formatted file size for attachment', function () {
    $ppsrDetail = PpsrDetail::factory()
        ->for(EquifaxReport::factory()->create())
        ->create([
            'registration_number' => null,
            'search_number' => '0000123456',
            'search_certificate_number' => '0000123456',
            'description' => 'Search Certificate',
            'file_path' => '/s3/ppsr-detail-certificate-pdf.pdf',
            'file_size' => '208400',
            'restriction_detail' => 'Sample description detail',
        ]);

    expect($ppsrDetail)
        ->formatted_file_size->toBe('0.20 MB');
});
