<?php

declare(strict_types=1);

use App\Quotes\Data\Input;
use App\Quotes\Institutions\AutopayCommercial\Calculations;
use Tests\Concerns\HasPayloads;
use Tests\QuoteTestCase;

uses(
    QuoteTestCase::class,
    HasPayloads::class,
)->group('Quotes');

describe(Calculations::class, function () {
    it('correctly includes a non property owner in the rate loadings', function (
        string $propertyOwner,
        float $expected,
    ) {
        $autopay = new Calculations(Input::fromArray([
            'property_owner' => $propertyOwner,
        ]));
        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Non property owner' => ['No', 1.5],
        'A property owner' => ['Yes', 0.0],
        'No inputs' => ['', 1.5],
    ]);
});
