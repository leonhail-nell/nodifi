<?php

declare(strict_types=1);

use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\EquifaxApplyScorecardId;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\InterfaceScoreCard;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('correctly identifies score card', function (
    ConsentAndReport $consentAndReport,
    InterfaceScoreCard $interfaceScorecard,
    PermissionType $permissionType,
    EquifaxApplyScorecardId $expected,
) {
    expect(
        EquifaxApplyScorecardId::resolvePermissionType($interfaceScorecard, $consentAndReport, $permissionType)
    )->toBe($expected);
})->with([
    'Consumer + Commercial - One Score' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::OneScore,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerCommercialOneScore,
    ],

    'Consumer + Commercial - Comprehensive' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::Comprehensive,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerCommercialComprehensive,
    ],

    'Consumer + Commercial - Negative' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::Negative,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerCommercialNegative,
    ],

    'Consumer + Commercial - Veda' => [
        ConsentAndReport::ConsumerCommercial,
        InterfaceScoreCard::Veda,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerCommercialVeda,
    ],
    'Consumer - One Score' => [
        ConsentAndReport::Default,
        InterfaceScoreCard::OneScore,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerOneScore,
    ],

    'Consumer - Comprehensive' => [
        ConsentAndReport::Default,
        InterfaceScoreCard::Comprehensive,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerComprehensive,
    ],

    'Consumer - Negative' => [
        ConsentAndReport::Default,
        InterfaceScoreCard::Negative,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerNegative,
    ],

    'Consumer - Veda' => [
        ConsentAndReport::Default,
        InterfaceScoreCard::Veda,
        PermissionType::Consumer,
        EquifaxApplyScorecardId::ConsumerVeda,
    ],

    'Commercial Negative' => [
        ConsentAndReport::Default,
        InterfaceScoreCard::Negative,
        PermissionType::Commercial,
        EquifaxApplyScorecardId::CommercialNegative,
    ],

    'Commercial Veda' => [
        ConsentAndReport::Default,
        InterfaceScoreCard::Veda,
        PermissionType::Commercial,
        EquifaxApplyScorecardId::CommercialVeda,
    ],

    'Commercial + Consumer Comprehensive' => [
        ConsentAndReport::CommercialConsumer,
        InterfaceScoreCard::Comprehensive,
        PermissionType::Commercial,
        EquifaxApplyScorecardId::CommercialConsumerComprehensive,
    ],

    'Commercial + Consumer Negative' => [
        ConsentAndReport::CommercialConsumer,
        InterfaceScoreCard::Negative,
        PermissionType::Commercial,
        EquifaxApplyScorecardId::CommercialConsumerNegative,
    ],

    'Commercial + Consumer Veda' => [
        ConsentAndReport::CommercialConsumer,
        InterfaceScoreCard::Veda,
        PermissionType::Commercial,
        EquifaxApplyScorecardId::CommercialConsumerVeda,
    ],
]);

it('returns the correct scorecard id of consumer apply', function (
    InterfaceScoreCard $interfaceScorecard,
    ConsentAndReport $consentAndReport,
    EquifaxApplyScorecardId $expected,
) {
    $collection = collect([
        'scorecardId' => [$interfaceScorecard->value],
        'consentAndReport' => [$consentAndReport->value],
        'permissionType' => PermissionType::Consumer->value,
    ]);

    expect(
        EquifaxApplyScorecardId::fromCollection($collection)[0]
    )->toBe($expected->value);
})->with([
    'Consumer' => [
        InterfaceScoreCard::Comprehensive,
        ConsentAndReport::Default,
        EquifaxApplyScorecardId::ConsumerComprehensive,
    ],
    'Consumer Commercial' => [
        InterfaceScoreCard::Comprehensive,
        ConsentAndReport::ConsumerCommercial,
        EquifaxApplyScorecardId::ConsumerCommercialComprehensive,
    ],
]);

it('returns the correct scorecard id of commercial apply', function (
    ConsentAndReport $consentAndReport,
    /** @var \App\Equifax\Enums\EquifaxApplyScorecardId[] */
    array $expected,
) {
    $collection = collect([
        'scorecardId' => null,
        'consentAndReport' => [$consentAndReport->value],
        'permissionType' => PermissionType::Commercial->value,
    ]);

    expect(EquifaxApplyScorecardId::fromCollection($collection))->toMatchArray($expected);
})->with([
    'Commercial' => [
        ConsentAndReport::Default,
        [
            EquifaxApplyScorecardId::CommercialNegative->value,
            EquifaxApplyScorecardId::CommercialVeda->value,
        ],
    ],
    'Commercial Consumer' => [
        ConsentAndReport::CommercialConsumer,
        [
            EquifaxApplyScorecardId::CommercialConsumerNegative->value,
            EquifaxApplyScorecardId::CommercialConsumerVeda->value,
            EquifaxApplyScorecardId::CommercialConsumerComprehensive->value,
        ],
    ],
]);
