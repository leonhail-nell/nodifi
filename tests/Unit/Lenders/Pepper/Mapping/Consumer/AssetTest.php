<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Asset;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Pepper
 * @group Lenders-PepperConsumer
 */
class AssetTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_asset_from_purchase()
    {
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

        $this->assertMatchesJsonSnapshot(Asset::fromModel($purchase)->toArray());
    }

    /**
     * @test
     *
     * @dataProvider registrationStateProvider
     */
    public function it_correctly_maps_purchase_registration_state(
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
    }

    /** @test */
    public function it_returns_purchase_details()
    {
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
    }

    public function registrationStateProvider(): iterable
    {
        yield 'Valid State' => [
            'South Australia',
            'SA',
        ];

        yield 'Null State' => [
            null,
            null,
        ];
    }
}
