<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\ScoreType\BehaviouralScoreData;
use App\Equifax\Enums\InterfaceScoreCard;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps behavioural data correctly', function () {
    expect(BehaviouralScoreData::fromRequest(new FakeScoreSeekerRequest()))
        ->toArray()->toMatchSnapshot()

        ->requestedScores->scorecardId->toMatchArray(['EM_2.0_XY_CR_B2C'])
        ->fileAccess->fileAccessClientReference->toBe('SBehRef01');
});

it('maps behavioural data without file number', function () {
    $request = new FakeScoreSeekerRequest([
        'fileNumber' => null,
    ]);

    expect(BehaviouralScoreData::fromRequest($request))
        ->fileAccess->fileAccessClientReference->toBeNull();
});

it('maps behavioural data with more scores', function () {
    $request = new FakeScoreSeekerRequest([
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
            InterfaceScoreCard::OneScore->value,
        ],
    ]);

    expect(BehaviouralScoreData::fromRequest($request))
        ->requestedScores->scorecardId->toHaveCount(2)
        ->requestedScores->scorecardId->toMatchArray([
            'EM_2.0_XY_CR_B2C',
            'ONE_1.0_XY_CR_B2C',
        ]);
});
