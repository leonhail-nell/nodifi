<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Asset;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Pepper
 * @group Lenders-PepperCommercial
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
            ])))
            ->create([
                'description' => 'This is test description',
            ]);

        $this->assertMatchesJsonSnapshot(Asset::fromPurchase($purchase)->toArray());
    }

    /**
     * @test
     *
     * @dataProvider applicationTargetProvider
     */
    public function it_correctly_maps_baloon_amount(string $targetState, float $expected)
    {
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

        $this->assertSame($expected, $asset['balloonAmount']);

    }

    public function applicationTargetProvider(): iterable
    {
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
    }
}
