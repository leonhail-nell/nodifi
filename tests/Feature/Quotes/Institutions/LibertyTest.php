<?php

declare(strict_types=1);

use App\Quotes\Actions\RunQuote;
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
});
