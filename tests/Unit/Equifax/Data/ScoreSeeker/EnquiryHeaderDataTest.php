<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\EnquiryHeaderData;
use App\Equifax\Enums\DataLevel;
use App\Equifax\Enums\PermissionTypeCode;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps enquiry header data correctly', function () {
    expect(EnquiryHeaderData::from(new FakeScoreSeekerRequest))
        ->toArray()->toMatchSnapshot()

        ->clientReference->toBe('my-ref-001')
        ->operatorId->toBe('1')
        ->operatorName->toBe('testing.admin')
        ->permissionTypeCode->toBe(PermissionTypeCode::ConsumerCommercial)
        ->productDataLevelCode->toBe(DataLevel::Comprehensive);
});
