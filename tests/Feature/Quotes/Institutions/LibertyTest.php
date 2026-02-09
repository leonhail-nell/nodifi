<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\Liberty;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Liberty::class, function () {
    it('handles missing rate', function () {
        test()->travelTo('2025-02-28');

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/liberty-undefined-rate-20250303'));

        expect($output)
            ->not->toHaveKey('nod-asset-liberty');
    });

    it('correctly identifies equalisation fee', function (array $input, float $expected) {
        $liberty = new Liberty(Input::fromArray($input));

        $liberty->getOutput();

        expect($liberty)->getEqualisationFee()->toBe($expected);
    })->with([
        '1 yr Property owner - Full Time - No Infringements' => [
            [
                'amount_required' => 50000,
                'employment_type' => 'Full Time',
                'credit_score_range' => 900,
                'term_current_employment' => 5,
                'term_previous_employment' => 20,
                'credit_history' => 'No Infringements',
                'residential_status' => 'Mortgage - Owner Occupied',
                'term_current_residential' => 12,
            ],
            0.0,
        ],
        '3 yrs Renter Private - Casual - No Infringements' => [
            [
                'amount_required' => 50000,
                'employment_type' => 'Casual',
                'credit_score_range' => 800,
                'term_current_employment' => 6,
                'term_previous_employment' => 30,
                'credit_history' => 'No Infringements',
                'residential_status' => 'Renter - Private',
                'term_current_residential' => 1,
            ],
            1000.0,
        ],
        'Property Owner - Casual - Paid Infringements' => [
            [
                'amount_required' => 50000,
                'employment_type' => 'Casual',
                'credit_score_range' => 500,
                'term_current_employment' => 1,
                'term_previous_employment' => 10,
                'credit_history' => 'Paid Infringements',
                'residential_status' => 'Mortgage - Owner Occupied',
                'term_current_residential' => 27,
            ],
            0.0,
        ],
        'No inputs' => [
            [
                'amount_required' => 0,
                'employment_type' => '',
                'credit_score_range' => 0,
                'term_current_employment' => 0,
                'term_previous_employment' => 0,
                'credit_history' => '',
                'residential_status' => '',
                'term_current_residential' => 0,
            ],
            0.0,
        ],
    ]);

    it('correctly identifies consumer risk grade', function () {
        $liberty = new Liberty(Input::fromArray([
            'amount_required' => 20000,
            'employment_type' => 'Full Time',
            'credit_score_range' => 450,
            'credit_history' => 'Unpaid Infringements',
            'residential_status' => 'Living with Parents',
        ]));

        expect($liberty->getApplicableColumn())->toBe('C');
    });

    it('handles A+ risk grade', function () {
        $liberty = new Liberty(Input::fromArray([
            'loan_product' => 'Consumer Asset',
            'asset_type' => 'Motor Vehicle',
            'amount_required' => 35000,
            'vehicle_condition' => 'New',
            'vehicle_purchase_price' => 35000,
            'employment_type' => 'Full Time',
            'residential_status' => 'Renter - Agent',
            'credit_score_range' => 999,
            'vehicle_year' => 2026,
            'term_requested' => '60',
        ]));

        expect($liberty->getOutput())
            ->quotable->toBe('Yes');

        expect($liberty->getApplicableColumn())->toBe('A+');
    });
});
