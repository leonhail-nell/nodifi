<?php

declare(strict_types=1);

use App\Equifax\Ppsr\Data\Responses\PpsrDetailData;
use App\Models\Application\EquifaxReport;
use App\Models\Application\PpsrDetail;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps ppsr details correctly', function () {
    Date::setTestNow('2024-03-23 03:40:21');

    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $ppsrDetails = PpsrDetail::factory(2)
        ->for($equifax = EquifaxReport::factory()->create())
        ->create([
            'file_path' => '/s3/ppsr-search-certificate.pdf',
            'restriction_detail' => 'Saved restriction access detail',
        ]);

    expect($dto = PpsrDetailData::from($equifax))
        ->toMatchSnapshot()
        ->and($dto)
        ->ppsrAttachments->toBeInstanceOf(DataCollection::class)
        ->ppsrAttachments->toHaveCount(2)
        ->each(function ($detail) {
            return expect($detail->value)
                ->toHaveKey('registrationNumber')
                ->toHaveKey('link')
                ->toHaveKey('fileSize')
                ->toHaveKey('fileName')
                ->toHaveKey('description')
                ->toHaveKey('restrictionDetail')
                ->fileName->toBe('ppsr-search-certificate.pdf')
                ->restrictionDetail->toBe('Saved restriction access detail');
        });
});
