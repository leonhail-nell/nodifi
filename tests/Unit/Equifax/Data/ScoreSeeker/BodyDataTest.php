<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\BodyData;
use App\Equifax\Data\ScoreSeeker\ScoreType\BehaviouralData;
use App\Equifax\Data\ScoreSeeker\ScoreType\WhatIfData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

/**
 * @param  class-string<\App\Equifax\Data\ScoreSeeker\ScoreType\ScoreTypeData>  $scoreType
 */
it('maps body data correctly', function (string $scoreType, ScoreSeekerReportType $reportType) {
    $request = new FakeScoreSeekerRequest([
        'reportType' => $reportType->value,
        'clientReference' => '892612274473336832',
    ]);

    expect(BodyData::from($request))
        ->toArray()->toMatchSnapshot()

        ->scoreType->toBeInstanceOf($scoreType)
        ->scoreType->toHaveProperty($reportType->toEquifax());
})->with([
    'What If' => [
        WhatIfData::class,
        ScoreSeekerReportType::WhatIf,
    ],
    'Behavioural' => [
        BehaviouralData::class,
        ScoreSeekerReportType::Behavioural,
    ],
]);
