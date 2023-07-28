<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Addresses;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Income;
use App\Models\Application\Loan;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class AddressesTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_address_from_business_applicant(): void
    {
        $business = Business::factory()
            ->lmgaf()
            ->for($application = Application::factory()->has(Loan::factory()->commercialEntity()))
            ->has(Address::factory()->for($application)->business())
            ->create();

        $this->assertMatchesJsonSnapshot(
            Arr::except(Addresses::fromBusiness($business)->toArray(), [
                'tradingAddress.addressId',
            ])
        );
    }

    /** @test */
    public function it_correctly_maps_an_address_from_income(): void
    {
        $income = Income::factory([
            'abn' => '89105230019',
            'nature_of_business' => 'Financial aggregation services',
        ])->currentSelfEmployed()->for($application = Application::factory()->has(Loan::factory()->commercialSoleTrader()))
            ->for(Address::factory()->business()->for($application))
            ->create();

        $this->assertMatchesJsonSnapshot(
            Arr::except(Addresses::fromIncome($income)->toArray(), [
                'tradingAddress.addressId',
            ])
        );
    }
}
