<?php

declare(strict_types=1);

use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ScoreCardId;
use App\Equifax\Exceptions\ScoreCardException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('correctly identifies score card for behavioural reports', function (
    PermissionType $permissionType,
    InterfaceScoreCard $interfaceScorecard,
    ScoreCardId $expected,
) {
    expect(
        ScoreCardId::resolveBehaviouralReport($interfaceScorecard, $permissionType)
    )->toBe($expected);
})->with([
    'Behavioural - Consumer + Commercial - One Score' => [
        PermissionType::ConsumerCommercial,
        InterfaceScoreCard::OneScore,
        ScoreCardId::ConsumerCommercialBehaviouralOneScore,
    ],

    'Behavioural - Consumer + Commercial - Comprehensive' => [
        PermissionType::ConsumerCommercial,
        InterfaceScoreCard::Comprehensive,
        ScoreCardId::ConsumerCommercialBehaviouralComprehensive,
    ],
]);

it('handles invalid behavioural report type', function () {
    ScoreCardId::resolveBehaviouralReport(
        InterfaceScoreCard::OneScore,
        PermissionType::CommercialConsumer
    );
})->throws(ScoreCardException::class);

it('correctly identifies score card for what if reports', function (
    PermissionType $permission,
    InterfaceScoreCard $scorecard,
    ScoreCardId $expected,
) {
    expect(ScoreCardId::resolveWhatIfReport(
        $scorecard,
        $permission
    ))->toBe($expected);
})->with([
    'What If - Consumer + Commercial - One Score' => [
        PermissionType::ConsumerCommercial,
        InterfaceScoreCard::OneScore,
        ScoreCardId::ConsumerCommercialOneScore,
    ],
    'What If - Consumer + Commercial - Comprehensive' => [
        PermissionType::ConsumerCommercial,
        InterfaceScoreCard::Comprehensive,
        ScoreCardId::ConsumerCommercialComprehensive,
    ],
    'What If - Consumer + Commercial - Negative' => [
        PermissionType::ConsumerCommercial,
        InterfaceScoreCard::Negative,
        ScoreCardId::ConsumerCommercialNegative,
    ],
    'What If - Consumer + Commercial - Veda' => [
        PermissionType::ConsumerCommercial,
        InterfaceScoreCard::Veda,
        ScoreCardId::ConsumerCommercialVeda,
    ],

    'What If - Commercial + Consumer - One Score' => [
        PermissionType::CommercialConsumer,
        InterfaceScoreCard::OneScore,
        ScoreCardId::ConsumerCommercialBehaviouralOneScore,
    ],
    'What If - Commercial + Consumer - Comprehensive' => [
        PermissionType::CommercialConsumer,
        InterfaceScoreCard::Comprehensive,
        ScoreCardId::CommercialConsumerComprehensive,
    ],
    'What If - Commercial + Consumer - Negative' => [
        PermissionType::CommercialConsumer,
        InterfaceScoreCard::Negative,
        ScoreCardId::CommercialConsumerNegative,
    ],
    'What If - Commercial + Consumer - Veda' => [
        PermissionType::CommercialConsumer,
        InterfaceScoreCard::Veda,
        ScoreCardId::CommercialConsumerVeda,
    ],
]);
