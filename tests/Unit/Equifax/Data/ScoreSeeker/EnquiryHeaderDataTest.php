<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\EnquiryHeaderData;
use App\Equifax\Enums\DataLevel;
use App\Equifax\Enums\PermissionTypeCode;
use Illuminate\Support\Arr;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps enquiry header data correctly', function () {
    $request = new FakeScoreSeekerRequest([
        'clientReference' => '892612274473336832',
    ]);

    $enquiryHeaderData = EnquiryHeaderData::from($request);

    expect(Arr::except(
        $enquiryHeaderData->toArray(),
        ['scor:client-reference']
    ))->toMatchSnapshot()

        ->and($enquiryHeaderData)
        ->clientReference->toBe('892612274473336832')
        ->operatorId->toBe('1')
        ->operatorName->toBe('testing.admin')
        ->permissionTypeCode->toBe(PermissionTypeCode::ConsumerCommercial)
        ->productDataLevelCode->toBe(DataLevel::Comprehensive);
});
