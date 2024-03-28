<?php

declare(strict_types=1);

use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\EquifaxApplyScorecardId;
use App\Equifax\Enums\InterfaceScoreCard;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('correctly identifies score card', function (
    ConsentAndReport $consentAndReport,
    InterfaceScoreCard $interfaceScorecard,
    EquifaxApplyScorecardId $expected,
) {
    expect(
        EquifaxApplyScorecardId::resolvePermissionType($interfaceScorecard, $consentAndReport)
    )->toBe($expected);
})->with([
    'Consumer + Commercial - One Score' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::OneScore,
        EquifaxApplyScorecardId::ConsumerCommercialOneScore,
    ],

    'Consumer + Commercial - Comprehensive' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::Comprehensive,
        EquifaxApplyScorecardId::ConsumerCommercialComprehensive,
    ],

    'Consumer + Commercial - Negative' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::Negative,
        EquifaxApplyScorecardId::ConsumerCommercialNegative,
    ],

    'Consumer + Commercial - Veda' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::Veda,
        EquifaxApplyScorecardId::ConsumerCommercialVeda,
    ],
    'Consumer - One Score' => [
        ConsentAndReport::Consumer,
        InterfaceScoreCard::OneScore,
        EquifaxApplyScorecardId::ConsumerOneScore,
    ],

    'Consumer - Comprehensive' => [
        ConsentAndReport::Consumer,
        InterfaceScoreCard::Comprehensive,
        EquifaxApplyScorecardId::ConsumerComprehensive,
    ],

    'Consumer - Negative' => [
        ConsentAndReport::Consumer,
        InterfaceScoreCard::Negative,
        EquifaxApplyScorecardId::ConsumerNegative,
    ],

    'Consumer - Veda' => [
        ConsentAndReport::Consumer,
        InterfaceScoreCard::Veda,
        EquifaxApplyScorecardId::ConsumerVeda,
    ],
]);

it('returns the correct scorecard id', function (
) {
    $collection = collect([
        'scorecardId' => [InterfaceScoreCard::Comprehensive->value],
        'consentAndReport' => [ConsentAndReport::Consumer->value],
    ]);

    expect(
        EquifaxApplyScorecardId::fromCollection($collection)[0]
    )->toBe(EquifaxApplyScorecardId::ConsumerComprehensive->value);
});
