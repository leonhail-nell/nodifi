<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\BodyData;
use App\Equifax\Data\ScoreSeeker\ScoreType\BehaviouralData;
use App\Equifax\Data\ScoreSeeker\ScoreType\ScoreTypeData;
use App\Equifax\Data\ScoreSeeker\ScoreType\WhatIfData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use Spatie\LaravelData\Optional;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

/**
 * @param  class-string<ScoreTypeData>  $scoreType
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

it('correctly omits other given name when resolving nested current name', function (?string $otherGivenName) {
    $request = new FakeScoreSeekerRequest([
        'otherGivenName' => $otherGivenName,
        'clientReference' => '12345',
    ]);

    expect(BodyData::from($request))
        ->toArray()->toMatchSnapshot()
        ->subjectIdentity->currentName->otherGivenName->toBeInstanceOf(Optional::class)
        ->toArray()->{'scor:subject-identity'}->{'scor:current-name'}->not->toHaveKey('scor:other-given-name');
})->with([
    'Null input' => [null],
    'Empty input' => [''],
    'Empty space' => [' '],
]);
