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
        ])->toArray(), [
            'ppsr' => 0,
            'monthly_account_fee' => 0,
            'maximum_broker_fee' => 0,
            'minimum_term' => 0,
            'payment_terms' => 0,
            'vehicle_age' => 0,
            'client_age' => 0,
        ]);
        expect($autopay->rateLoadings())->toBe($expected);
    })->with([
        'Non property owner' => ['No', 1.5],
        'A property owner' => ['Yes', 0.0],
        'No inputs' => ['', 1.5],
    ]);
});
