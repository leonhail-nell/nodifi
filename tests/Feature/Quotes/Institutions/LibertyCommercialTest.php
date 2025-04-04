<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Data\Input;
use App\Quotes\Institutions\LibertyCommercial;
use App\Quotes\Institutions\LibertyCommercial\Calculations;
use App\Quotes\Models\Rates\LibertyCommercialBaseRate;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

describe(LibertyCommercial::class, function () {
    it('correctly matches rate', function () {
        test()->travelTo('2025-03-31');

        LibertyCommercialBaseRate::truncate();
        LibertyCommercialBaseRate::create([
            'tier' => 'AA',
            'max_ltv' => 150,
            'age' => 'Used 10+',
            'rate' => 6.59,
        ]);

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/liberty-commercial-quote-3-test-20250331'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-liberty-commercial')
            ->lenders->{'nod-asset-liberty-commercial'}->{'actual-payment'}->{'base-rate'}->toBe(6.34);
    });

    it('gets maximum rate add on', function (
        array $dbRate,
        array $inputs,
        float $expected,
    ) {
        LibertyCommercialBaseRate::truncate();
        LibertyCommercialBaseRate::create($dbRate);

        $liberty = new Calculations(Input::fromArray($inputs)->toArray(), [
            'ppsr' => 0,
            'lender_establishment_fee' => 0,
            'monthly_account_fee' => 0,
            'minimum_broker_fee' => 0,
            'max_age_eot' => 0,
            'maximumRateAddons' => [
                'A tiers' => 6,
                'Non A tiers' => 10,
            ],
            'vehicle_age' => 0,
        ]);

        expect(round($liberty->getMaximumRate(), 2))->toBe($expected);
    })->with([
        'A tiers with rate add on 6' => [
            [
                'tier' => 'AA',
                'max_ltv' => 150,
                'age' => 'Used 0-4',
                'rate' => 5.59,
            ],
            [
                'vehicle_condition' => 'Used',
                'vehicle_year' => '2015',
                'residential_status' => 'Renter Agent',
                'credit_history' => 'No Infringements',
                'credit_score_range' => '600',
                'abn_registered_term' => 5.250269792045281,
                'gst_registered_term' => 5.25026979204934,
                'property_owner' => 'Yes',
            ],
            11.59,
        ],
        'Non A tiers with rate add on 10' => [
            [
                'tier' => 'C (renter)',
                'max_ltv' => 80,
                'age' => 'New',
                'rate' => 15.49,
            ],
            [
                'vehicle_condition' => 'New',
                'vehicle_year' => '2025',
                'residential_status' => 'Renter Agent',
                'credit_history' => 'No Infringements',
                'credit_score_range' => '600',
                'abn_registered_term' => 1,
                'gst_registered_term' => 1,
                'property_owner' => 'No',
            ],
            25.49,
        ],
        'No inputs and default rate add on is 10' => [
            [
                'tier' => 'C (renter)',
                'max_ltv' => 80,
                'age' => 'New',
                'rate' => 15.49,
            ],
            [],
            10,
        ],
    ]);
});
