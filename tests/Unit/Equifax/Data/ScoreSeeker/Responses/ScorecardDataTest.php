<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\Responses\ScorecardData;
use App\Equifax\Enums\InterfaceScoreCard;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps score card data response', function (array $response) {
    expect($dto = ScorecardData::fromScorecard($response))
        ->equifaxId->toBe('240224-18BFC-61021')
        ->scores->toHaveCount(1)
        ->and($dto->scores->first())
        ->scoreCardId->toBe(InterfaceScoreCard::Comprehensive)
        ->riskOdd->toBe('1.01')
        ->score->toBe('202');
})->with([
    'One Score' => [
        [
            'vs:response' => [
                'vs:product-header' => [
                    'vs:enquiry-id' => '240224-18BFC-61021',
                ],
                'vs:score-data' => [
                    'vs:score' => [
                        'vs:scorecard' => [
                            '_attributes' => ['id' => 'EM_2.0_XY_CR_B2C'],
                        ],
                        'vs:risk-odds' => '1.01',
                        'vs:score-masterscale' => '202',
                    ],
                ],
            ],
        ],
    ]]);

it('maps score card data response with multiple score card ids', function (array $response) {
    expect($dto = ScorecardData::fromScorecard($response))
        ->equifaxId->toBe('240224-19BFC-61022')
        ->scores->toHaveCount(2)
        ->and($dto->scores[0])
        ->scoreCardId->toBe(InterfaceScoreCard::Comprehensive)
        ->riskOdd->toBe('1.01')
        ->score->toBe('202')
        ->and($dto->scores[1])
        ->scoreCardId->toBe(InterfaceScoreCard::OneScore)
        ->riskOdd->toBe('2.01')
        ->score->toBe('300');
})->with([
    'Multiple Scores' => [
        [
            'vs:response' => [
                'vs:product-header' => [
                    'vs:enquiry-id' => '240224-19BFC-61022',
                ],
                'vs:score-data' => [
                    'vs:score' => [
                        [
                            'vs:scorecard' => [
                                '_attributes' => ['id' => 'EM_2.0_XY_CR_B2C'],
                            ],
                            'vs:risk-odds' => '1.01',
                            'vs:score-masterscale' => '202',
                        ],
                        [
                            'vs:scorecard' => [
                                '_attributes' => ['id' => 'ONE_1.0_XY_CR_B2C'],
                            ],
                            'vs:risk-odds' => '2.01',
                            'vs:score-masterscale' => '300',
                        ],
                    ],
                ],
            ],
        ],
    ]]);
