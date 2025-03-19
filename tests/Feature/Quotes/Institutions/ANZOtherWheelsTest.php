<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
use App\Quotes\Institutions\ANZOtherWheels;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class
)->group('Quotes');

describe(ANZOtherWheels::class, function () {
    it('handles a refinance quote without vehicle purchase price', function () {
        // These particular inputs are still knocked out by other lending criteria,
        // however, this test exists to ensure a division by zero error does not
        // bubble up when running the negative equity streamline calculations.
        test()->travelTo('2025-03-19');

        $output = app(RunQuote::class)($this->fixture('quotes/payloads/anz-other-wheels/divide-by-zero-20250319'));

        expect($output)->lenders->not->toHaveKey('nod-asset-anz-other-wheels');
    });
});
