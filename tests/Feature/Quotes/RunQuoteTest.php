<?php

use App\Quotes\Actions\RunQuote;
use Database\Seeders\Quotes\QuotesSystemSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\AssertableJsonString;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(
    TestCase::class,
    HasPayloads::class
)->group('Quotes');

beforeEach(function () {
    Artisan::call('migrate:fresh', [
        '--database' => 'quotes',
        '--path' => 'database/migrations/quotes',
        '--seed' => true,
        '--seeder' => QuotesSystemSeeder::class,
    ]);
});

describe(RunQuote::class, function () {
    it('can run a quote', function (string $name, array $lenders) {
        // Fix time such that all the relative dates, ages, etc. are consistent. This should
        // probably change whenever making updates to calculations from the ultimate calc.
        test()->travelTo('2025-02-28');

        // There is some grim legacy code inside of the quote tool that we've ported
        // across from Lightning so for the purposes of these tests let us simply
        // disable all of the error reporting that we know we don't care about.
        error_reporting(E_ERROR | E_PARSE | E_NOTICE);

        $this->withoutDeprecationHandling();
        $this->withoutExceptionHandling();

        $fixture = $this->fixture("quotes/{$name}");

        if (Str::of($name)->startsWith('commercial_')) {
            // Calculate the abn_registered_term based on the abn_registered_date
            Arr::set(
                $fixture,
                'abn_registered_term',
                Date::createFromFormat('d/m/Y', Arr::pull($fixture, 'abn_registered_date'))->startOfDay()->diffInYears()
            );

            // Calculate the gst_registered_term based on the gst_registered_date
            Arr::set(
                $fixture,
                'gst_registered_term',
                Date::createFromFormat('d/m/Y', Arr::pull($fixture, 'gst_registered_date'))->startOfDay()->diffInYears()
            );
        } else {
            Arr::forget($fixture, ['abn_registered_date', 'gst_registered_date']);
            Arr::set($fixture, 'abn_registered_term', '');
            Arr::set($fixture, 'gst_registered_term', '');
        }

        $output = app(RunQuote::class)($fixture);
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
    });
})->with([
    // Commercial lending quotes
    'Commercial - Quote 1' => ['commercial_1', ['angle', 'pepper', 'dynamoney', 'capital', 'metro', 'resimac', 'westpac', 'liberty-commercial', 'flexi-commercial', 'plenti', 'afs', 'selfco-leasing', 'finance-one-commercial', 'morris', 'autopay-commercial']],
    'Commercial - Quote 2' => ['commercial_2', ['angle', 'pepper', 'dynamoney', 'capital', 'metro', 'anz-edge', 'resimac', 'westpac', 'flexi-commercial', 'plenti', 'afs', 'selfco-leasing', 'finance-one-commercial', 'morris', 'autopay-commercial']],
    'Commercial - Quote 3' => ['commercial_3', ['angle', 'pepper', 'dynamoney', 'capital', 'metro', 'anz-edge', 'resimac', 'liberty-commercial', 'flexi-commercial', 'plenti', 'afs', 'selfco-leasing', 'finance-one-commercial', 'morris']],
    'Commercial - Quote 4' => ['commercial_4', []],
    'Commercial - Quote 5' => ['commercial_5', ['dynamoney', 'resimac', 'selfco-leasing']],
    'Commercial - Quote 6' => ['commercial_6', ['dynamoney', 'anz-other-wheels']],
    'Commercial - Quote 7' => ['commercial_7', ['dynamoney', 'resimac', 'anz-other-wheels']],
    'Commercial - Quote 8' => ['commercial_8', ['pepper', 'dynamoney', 'capital', 'flexi-commercial', 'selfco-leasing', 'morris']],
    'Commercial - Quote 9' => ['commercial_9', ['angle', 'pepper', 'dynamoney', 'capital', 'metro', 'resimac', 'westpac', 'flexi-commercial', 'selfco-leasing', 'finance-one-commercial', 'anz-other-wheels', 'morris']],
    'Commercial - Quote 10' => ['commercial_10', ['angle', 'pepper', 'dynamoney', 'capital', 'resimac', 'selfco-leasing', 'finance-one-commercial', 'morris']],

    // Consumer lending quotes
    'Consumer - Quote 11' => ['consumer_1', ['plenti', 'afs', 'alex-bank', 'pepper-consumer', 'latitude', 'liberty', 'wisr-auto', 'now-finance']],
    'Consumer - Quote 12' => ['consumer_2', ['latitude', 'wisr-auto', 'now-finance']],
    'Consumer - Quote 13' => ['consumer_3', ['plenti', 'afs', 'pepper-consumer', 'latitude']],
    'Consumer - Quote 14' => ['consumer_4', ['ammf']],
    'Consumer - Quote 15' => ['consumer_5', ['afs']],
    'Consumer - Quote 16' => ['consumer_6', ['plenti', 'afs', 'alex-bank', 'pepper-consumer', 'latitude', 'first-mac', 'liberty', 'wisr-auto', 'now-finance', 'metro-consumer', 'autopay-consumer']],
    'Consumer - Quote 17' => ['consumer_7', ['afs', 'alex-bank', 'pepper-consumer', 'latitude', 'first-mac', 'liberty', 'wisr-auto', 'now-finance', 'metro-consumer', 'autopay-consumer']],
    'Consumer - Quote 18' => ['consumer_8', ['afs', 'latitude']],
    'Consumer - Quote 19' => ['consumer_9', ['afs', 'pepper-consumer', 'latitude', 'first-mac', 'wisr-auto', 'now-finance']],
    'Consumer - Quote 20' => ['consumer_10', ['plenti', 'afs', 'pepper-consumer', 'latitude', 'liberty', 'now-finance', 'autopay-consumer']],
]);
