<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\ScoreType\WhatIfScoreData;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps what if data correctly', function (
    $accountTypeCode,
    string $permissionType,
    string $expectedScorecardId,
) {
    $request = new FakeScoreSeekerRequest([
        'permissionType' => $permissionType,
        'accountTypeCode' => $accountTypeCode->value,
        'reportType' => ScoreSeekerReportType::WhatIf->value,
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
    ]);

    expect(WhatIfScoreData::from($request))
        ->toArray()->toMatchSnapshot()
        ->requestedScores->scorecardId->toMatchArray([
            $expectedScorecardId,
        ])
        ->enquiry->accountTypeCode->toBe($accountTypeCode)
        ->enquiry->enquiryAmount->enquiryAmount->toEqual(Money::make(1500))
        ->enquiry->enquiryClientReference->toBe('SBehRef01');
})->with([
    'CommercialAccountTypeCode' => [
        CommercialAccountTypeCode::BridgingFinance,
        PermissionType::CommercialConsumer->value,
        'CCAI_2.0_YX_CR',
    ],
    'ConsumerAccountTypeCode' => [
        ConsumerAccountTypeCode::BuyNowPayLaterFacility,
        PermissionType::ConsumerCommercial->value,
        'EA_2.0_XY_CR_SCSK',
    ],
]);

it('maps what-if data without file number', function () {
    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::WhatIf->value,
    ]);
    unset($request['fileNumber']);

    expect(WhatIfScoreData::from($request))
        ->enquiry->enquiryClientReference->toBeInstanceOf(Optional::class);
});

it('maps what if data with more scores', function () {
    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::WhatIf->value,
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
            InterfaceScoreCard::OneScore->value,
        ],
    ]);

    expect(WhatIfScoreData::from($request))
        ->requestedScores->scorecardId->toMatchArray([
            'EA_2.0_XY_CR_SCSK',
            'ONE_1.0_XY_CR',
        ]);
});
