<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ScoreCardId;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps the score seeker data for a what if report correctly', function () {
    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::WhatIf->value,
        'scoreCardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
        'clientReference' => '892612274473336832',
    ]);

    expect(ScoreSeekerData::from($request))
        ->toArray()->toMatchSnapshot()

        ->request->scoreType->toHaveProperty('whatIf')
        ->request->scoreType->whatIf->requestedScores->scorecardId->toMatchArray([
            ScoreCardId::ConsumerCommercialComprehensive->value,
        ]);
});

it('maps the score seeker data for a behavioural report correctly', function () {
    $request = new FakeScoreSeekerRequest([
        'reportType' => ScoreSeekerReportType::Behavioural->value,
        'scoreCardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
        'clientReference' => '892612274473336832',
    ]);

    expect(ScoreSeekerData::from($request))
        ->toArray()->toMatchSnapshot()

        ->request->scoreType->toHaveProperty('behavioural')
        ->request->scoreType->behavioural->requestedScores->scorecardId->toMatchArray([
            ScoreCardId::ConsumerCommercialBehaviouralComprehensive->value,
        ]);
});
