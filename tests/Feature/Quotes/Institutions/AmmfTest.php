<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\AMMF;
use App\Quotes\Models\Rates\AmmfBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

beforeEach(function () {
    test()->travelTo('2025-03-13');
});

describe(AMMF::class, function () {
    it('should be quotable', function () {
        AmmfBaseRate::truncate();
        AmmfBaseRate::create([
            'asset_type' => 'Consumer Marine & Motorcycle',
            'criteria' => 'Standard',
            'amount' => 'Over $35,000',
            'rate' => '12.45',
        ]);
        $output = app(RunQuote::class)($this->fixture('quotes/payloads/ammf-quote-14-test-20250313'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-ammf')
            ->lenders->{'nod-asset-ammf'}->{'actual-payment'}->{'base-rate'}->toBe(10.950000000000006);
    });

    it('correctly identifies the criteria rate', function (?int $creditScoreRange, string $criteria) {
        $ammf = new Ammf(Input::fromArray([
            'credit_score_range' => $creditScoreRange,
        ])->toArray());

        expect($ammf->getCriteriaRate())->toBe($criteria);
    })->with([
        'No credit score' => [null, 'Standard'],
        'Zero credit score' => [0, 'Standard'],
        '499 credit score' => [499, 'Limited'],
        '670 credit score' => [670, 'Standard'],
        '750 credit score' => [750, 'Prime'],
        '1050 credit score' => [1050, 'Prime Plus'],
    ]);

    it('correctly identifies criteria rate for commercial asset', function () {
        $ammf = new Ammf(Input::fromArray([
            'credit_score_range' => 800,
            'loan_product' => 'Commercial Asset',
        ])->toArray());

        expect($ammf->getCriteriaRate())->toBe('Standard');
    });
});
