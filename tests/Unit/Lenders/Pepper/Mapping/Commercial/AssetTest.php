<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Asset;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('maps asset from purchase', function () {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->targetAssister()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
        ])))
        ->create([
            'description' => 'This is test description',
        ]);

    expect(Asset::fromPurchase($purchase)->toArray())->toMatchSnapshot();
});

it('correctly maps baloon amount', function (string $targetState, float $expected) {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->{$targetState}()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
        ])))
        ->create([
            'description' => 'This is test description',
        ]);

    $asset = Asset::fromPurchase($purchase)->toArray();

    expect($asset['balloonAmount'])->toBe($expected);
})->with('applicationTargetProvider');

it('correctly maps purchase registration state', function (
    ?string $registrationState,
    ?string $expected,
) {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->targetAssister()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
        ])))
        ->create([
            'description' => 'This is test description',
            'registration_state' => $registrationState,
        ]);

    $asset = Asset::fromPurchase($purchase)->toArray();

    if ($registrationState) {
        $this->assertSame($expected, $asset['registrationState']);
    } else {
        $this->assertArrayNotHasKey('registrationState', $asset);
    }
})->with('registrationStateProvider');

dataset('applicationTargetProvider', function () {
    yield 'Application Target - Assister' => [
        'targetAssister',
        2500.0,
    ];

    yield 'Application Target - Lender' => [
        'targetLender',
        1500.0,
    ];

    yield 'No Application Target' => [
        'targetNone',
        1500.0,
    ];
});

dataset('registrationStateProvider', function () {
    yield 'Valid State' => [
        'South Australia',
        'SA',
    ];

    yield 'Null State' => [
        null,
        null,
    ];
});
