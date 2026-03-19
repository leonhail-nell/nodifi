<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use Illuminate\Testing\AssertableJsonString;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

beforeEach(function () {
    // Fix time such that all the relative dates, ages, etc. are consistent. This should
    // probably change whenever making updates to calculations from the ultimate calc.
    test()->travelTo('2026-02-27');
});

describe(RunQuote::class, function () {
    it('can run a quote', function (string $name, array $lenders) {
        // There is some grim legacy code inside of the quote tool that we've ported
        // across from Lightning so for the purposes of these tests let us simply
        // disable all of the error reporting that we know we don't care about.
        error_reporting(E_ERROR | E_PARSE | E_NOTICE);

        $this->withoutDeprecationHandling();
        $this->withoutExceptionHandling();

        $output = app(RunQuote::class)($this->fixture("quotes/{$name}"));
        $lenders = array_map(fn (string $lender) => "nod-asset-{$lender}", $lenders);

        expect($output)
            ->lenders->toOnlyHaveKeys($lenders)
            ->lenders->toHaveCount(count($lenders));

        new AssertableJsonString($output)->assertStructure([
            'lenders',
            'required-amount',
            'term-years',
            'interest-rate',
            'broker-fee',
            'discount-rate',
            'inputs',
        ]);
    })->with([
        // Commercial lending quotes
        'Commercial - Quote 1' => ['commercial_1', ['angle', 'pepper', 'dynamoney', 'capital', 'metro', 'resimac', 'westpac', 'flexi-commercial', 'plenti', 'selfco-leasing', 'finance-one-commercial', 'autopay-commercial', 'azora-commercial', 'branded-commercial', 'money-tech-commercial']],
        'Commercial - Quote 2' => ['commercial_2', ['dynamoney', 'capital', 'metro', 'anz-edge', 'westpac', 'flexi-commercial', 'branded-commercial', 'money-tech-commercial']],
        'Commercial - Quote 3' => ['commercial_3', ['angle', 'dynamoney', 'capital', 'resimac', 'liberty-commercial', 'flexi-commercial', 'plenti', 'selfco-leasing', 'finance-one-commercial', 'morris', 'azora-commercial', 'autopay-commercial', 'money-tech-commercial']],
        'Commercial - Quote 4' => ['commercial_4', ['morris', 'azora-commercial', 'money-tech-commercial']],
        'Commercial - Quote 5' => ['commercial_5', ['angle', 'pepper', 'dynamoney', 'capital', 'metro', 'resimac', 'westpac', 'flexi-commercial', 'plenti', 'selfco-leasing', 'azora-commercial', 'money-tech-commercial']],
        'Commercial - Quote 6' => ['commercial_6', ['dynamoney', 'capital', 'westpac', 'flexi-commercial', 'anz-other-wheels']],
        'Commercial - Quote 7' => ['commercial_7', ['dynamoney', 'resimac', 'flexi-commercial', 'anz-other-wheels', 'money-tech-commercial']],
        'Commercial - Quote 8' => ['commercial_8', ['angle', 'pepper', 'dynamoney', 'metro', 'resimac', 'morris', 'selfco-leasing']],
        'Commercial - Quote 9' => ['commercial_9', ['angle', 'pepper', 'dynamoney', 'capital', 'resimac', 'westpac', 'flexi-commercial', 'selfco-leasing', 'finance-one-commercial', 'morris', 'anz-other-wheels', 'azora-commercial', 'money-tech-commercial']],
        'Commercial - Quote 10' => ['commercial_10', ['angle', 'pepper', 'dynamoney', 'capital', 'resimac', 'selfco-leasing', 'finance-one-commercial', 'morris']],

        // // Consumer lending quotes
        'Consumer - Quote 11' => ['consumer_1', ['alex-bank', 'pepper-consumer', 'latitude', 'plenti', 'liberty', 'wisr-auto', 'now-finance', 'branded-consumer', 'azora-consumer', 'autopay-consumer', 'metro-consumer', 'first-mac']],
        'Consumer - Quote 12' => ['consumer_2', ['latitude', 'wisr-auto', 'now-finance', 'branded-consumer', 'autopay-consumer', 'pepper-consumer', 'metro-consumer', 'first-mac', 'plenti-auto-mortgage']],
        'Consumer - Quote 13' => ['consumer_3', ['pepper-consumer', 'latitude', 'plenti', 'branded-consumer', 'azora-consumer', 'autopay-consumer', 'metro-consumer', 'first-mac', 'now-finance', 'liberty']],
        'Consumer - Quote 14' => ['consumer_4', ['pepper-consumer', 'latitude', 'plenti', 'branded-consumer', 'autopay-consumer', 'metro-consumer', 'now-finance', 'liberty', 'wisr-auto', 'alex-bank']],
        'Consumer - Quote 15' => ['consumer_5', []],
        'Consumer - Quote 16' => ['consumer_6', ['alex-bank', 'pepper-consumer', 'latitude', 'plenti-auto-mortgage', 'first-mac', 'liberty', 'wisr-auto', 'now-finance', 'metro-consumer', 'autopay-consumer', 'branded-consumer', 'azora-consumer']],
        'Consumer - Quote 17' => ['consumer_7', ['first-mac', 'liberty', 'wisr-auto', 'now-finance', 'metro-consumer', 'autopay-consumer', 'azora-consumer']],
        'Consumer - Quote 18' => ['consumer_8', ['alex-bank', 'latitude', 'branded-consumer']],
        'Consumer - Quote 19' => ['consumer_9', ['pepper-consumer', 'latitude', 'now-finance', 'branded-consumer', 'autopay-consumer']],
        'Consumer - Quote 20' => ['consumer_10', ['pepper-consumer', 'latitude', 'liberty', 'wisr-auto', 'now-finance', 'autopay-consumer', 'azora-consumer', 'plenti-auto-mortgage']],
    ]);
});
