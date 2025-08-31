<?php

declare(strict_types=1);

use App\Quotes\Institutions\AlexBank\Enums\ComprehensiveCreditScoreRange;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes', 'Quotes-Enums');

describe(ComprehensiveCreditScoreRange::class, function () {
    it('correctly maps from credit score', function (
        int $creditScore,
        ComprehensiveCreditScoreRange $expected,
    ) {
        expect(ComprehensiveCreditScoreRange::fromCreditScore($creditScore))->toBe($expected);
    })->with([
        'No credit score' => [0, ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred],
        'Over 600 credit score' => [601, ComprehensiveCreditScoreRange::SixHundredOneToSixHundredFifty],
        '650 credit score' => [650, ComprehensiveCreditScoreRange::SixHundredOneToSixHundredFifty],
        'Over 650 credit score' => [651, ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred],
        '700 credit score' => [700, ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred],
        'Under 750 credit score' => [701, ComprehensiveCreditScoreRange::SevenHundredOneToSevenHundredFifty],
        '750 credit score' => [750, ComprehensiveCreditScoreRange::SevenHundredOneToSevenHundredFifty],
        'Over 750 credit score' => [751, ComprehensiveCreditScoreRange::SevenHundredFiftyOneToEightHundred],
        '800 credit score' => [800, ComprehensiveCreditScoreRange::SevenHundredFiftyOneToEightHundred],
        'Over 800 credit score' => [801, ComprehensiveCreditScoreRange::EightHundredOneToEightHundredFifty],
        '850 credit score' => [850, ComprehensiveCreditScoreRange::EightHundredOneToEightHundredFifty],
        'Over 850 credit score' => [851, ComprehensiveCreditScoreRange::EightHundredFiftyOneToNineHundred],
        '900 credit score' => [900, ComprehensiveCreditScoreRange::EightHundredFiftyOneToNineHundred],
        'Over 900 credit score' => [901, ComprehensiveCreditScoreRange::NineHundredOneToNineHundredFifty],
        '950 credit score' => [950, ComprehensiveCreditScoreRange::NineHundredOneToNineHundredFifty],
        'Over 950 credit score' => [951, ComprehensiveCreditScoreRange::OverNineHundredFiftyOne],
        '1000 credit score' => [1000, ComprehensiveCreditScoreRange::OverNineHundredFiftyOne],
        'Below 600 credit score' => [599, ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred],
        'Negative credit score' => [-50, ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred],
    ]);
});
