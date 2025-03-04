<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Institutions\WisrAuto;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

describe(WisrAuto::class, function () {
    it('correctly handles null credit score range', function () {
        test()->travelTo('2025-03-03');

        $output = app(RunQuote::class)($this->fixture('quotes/wisr-negative-base-rate-20250303'));

        expect($output)
            ->lenders->toHaveKey('nod-asset-wisr-auto')
            ->lenders->{'nod-asset-wisr-auto'}->{'actual-payment'}->{'base-rate'}->toBe(7.74);
    });
});
