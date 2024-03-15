<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\ScoreType\WhatIfScoreData;
use App\Equifax\Enums\AccountTypeCode;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Nodifi\Money\Money;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps what if data correctly', function () {
    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::WhatIf->value,
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
    ]);

    expect(WhatIfScoreData::from($request))
        ->toArray()->toMatchSnapshot()
        ->requestedScores->scorecardId->toMatchArray([
            'EA_2.0_XY_CR_SCSK',
        ])
        ->enquiry->accountTypeCode->toBe(AccountTypeCode::CommBridgingFinance)
        ->enquiry->enquiryAmount->enquiryAmount->toEqual(Money::make(1500))
        ->enquiry->enquiryClientReference->toBe('SBehRef01');
});

it('maps what-if data without file number', function () {
    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::WhatIf->value,
        'fileNumber' => null,
    ]);

    expect(WhatIfScoreData::from($request))
        ->enquiry->enquiryClientReference->toBeNull();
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
