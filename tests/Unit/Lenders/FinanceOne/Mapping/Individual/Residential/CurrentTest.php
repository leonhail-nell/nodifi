<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Residential;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Current;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class CurrentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_current_occupancy()
    {
        $this->assertMatchesJsonSnapshot(
            Current::fromOccupancy($this->application->primaryApplicant()->current_occupancy)->toArray()
        );
    }

    /** @test */
    public function it_correctly_sends_number_of_individuals_on_lease()
    {
        $this->application->primaryApplicant()->occupancies()->delete();

        $currentOccupancy = $this->application->primaryApplicant()->occupancies()->save(
            Occupancy::factory()->rentingAgent()->create([
                'start_date' => Date::parse('2022-01-01'),
                'occupancy_situation' => 'Current',
                'lender' => [
                    'financeOne' => [
                        'numberOfIndividualOnLease' => 2,
                    ],
                ],
            ])
        );

        $currentAddress = $this->application->addresses()->save(
            Address::factory()->create()
        );

        $currentAddress->occupancies()->save($currentOccupancy);

        $occupancy = Current::fromOccupancy($currentOccupancy)->toArray();

        $this->assertEquals($occupancy['numberOfIndividualsOnLease'], $currentOccupancy->lender->financeOne->numberOfIndividualOnLease);
    }

    /** @test */
    public function it_returns_sanitize_reference_phone()
    {
        $occupancy = $this->application->primaryApplicant()->occupancies->first();

        $occupancy->application->references->first->isLandlord()->forceFill([
            'phone' => '(03) 936 96399',
        ])->save();

        $this->assertSame('0393696399', Current::fromOccupancy($occupancy)->toArray()['contact']['phone']);
    }
}
