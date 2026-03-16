<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\MoneyTechCommercial\Calculations;
use App\Quotes\Institutions\MoneyTechCommercial\Definitions;
use App\Quotes\Institutions\MoneyTechCommercial\KnockOuts;
use Tests\QuoteTestCase;

uses(QuoteTestCase::class)->group('Quotes', 'Quotes-MoneyTech-Commercial');

it('correctly assesses full doc loan amount rules', function (float $amountRequired, bool $expected) {
    $input = Input::fromArray([
        'asset_type' => 'Motor Vehicle',
        'property_owner' => 'Yes',
        'term_requested' => 60,
        'amount_required' => $amountRequired,
        'business_income_verification_method' => 'Full Documentation',
        'abn_registered_term' => 2,
        'gst_registered_term' => 1,
    ]);

    expect(new KnockOuts($input, new Calculations($input)))->assessFullDocLoans()->toBe($expected);
})->with([
    'well below maximum' => [500_000, true],
    'just below maximum' => [1_999_999, true],
    'at one below maximum' => [Definitions::FULL_DOC_RULE_MAXIMUM_LOAN_AMOUNT - 1, true],
    'at maximum' => [Definitions::FULL_DOC_RULE_MAXIMUM_LOAN_AMOUNT, false],
    'above maximum' => [2_500_000, false],
]);
