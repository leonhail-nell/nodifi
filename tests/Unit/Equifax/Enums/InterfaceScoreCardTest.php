<?php

declare(strict_types=1);

use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\ScoreCardId;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Enums');

it('returns proper enum value for interface score card', function (
    ScoreCardId $scoreCardId,
    InterfaceScoreCard $expected,
) {
    expect(InterfaceScoreCard::fromScoreCardId($scoreCardId))->toBe($expected);
})->with([
    'One Score - ConsumerCommercial' => [
        ScoreCardId::ConsumerCommercialOneScore,
        InterfaceScoreCard::OneScore,
    ],
    'One Score - CommercialConsumer' => [
        ScoreCardId::ConsumerCommercialBehaviouralOneScore,
        InterfaceScoreCard::OneScore,
    ],
    'Comprehensive - CommercialConsumer' => [
        ScoreCardId::CommercialConsumerComprehensive,
        InterfaceScoreCard::Comprehensive,
    ],
    'Comprehensive as Default' => [
        ScoreCardId::ConsumerCommercialBehaviouralComprehensive,
        InterfaceScoreCard::Comprehensive,
    ],
]);
