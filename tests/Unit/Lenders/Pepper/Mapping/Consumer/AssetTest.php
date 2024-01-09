<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Asset;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Pepper', 'Lenders-PepperConsumer');

it('maps asset from purchase', function () {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->targetAssister()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
            'requested_balloon' => '500',
        ])))
        ->create([
            'description' => 'This is test description',
        ]);

    expect(Asset::fromModel($purchase)->toArray())->toMatchSnapshot();
});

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

    $asset = Asset::fromModel($purchase)->toArray();

    if ($registrationState) {
        $this->assertSame($expected, $asset['registrationState']);
    } else {
        $this->assertArrayNotHasKey('registrationState', $asset);
    }
})->with('registrationStateProvider');

it('returns purchase details', function () {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->targetAssister()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
            'requested_balloon' => '500',
        ])))
        ->create([
            'description' => 'This is test description',
        ]);

    $asset = Asset::fromModel($purchase)->toArray();

    $this->assertArrayHasKey('make', $asset);
    $this->assertArrayHasKey('model', $asset);
    $this->assertArrayHasKey('variant', $asset);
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
