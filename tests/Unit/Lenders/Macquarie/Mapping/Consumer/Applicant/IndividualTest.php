<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Consumer\Applicant;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class IndividualTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_individual_applicant(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertArrayHasKey('employment', $individualApplicant);
        $this->assertArrayHasKey('financial_statement', $individualApplicant);
        $this->assertMatchesJsonSnapshot($individualApplicant);
    }

    /** @test */
    public function it_returns_correct_individual_application_type(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame($individualApplicant['individual_applicant_type'], ApplicantType::individual()->value);
    }

    /** @test */
    public function it_has_zero_values_for_spouse_income(): void
    {
        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $individualApplicant = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertSame('0.00', $individualApplicant['financial_statement']['financial_income']['spouse_gross_income']);
        $this->assertSame('0.00', $individualApplicant['financial_statement']['financial_income']['spouse_net_income']);
    }

    /** @test */
    public function it_does_not_return_previous_address_if_person_has_no_previous_address(): void
    {
        $this->application->getPrimaryPerson()->occupancies()->delete();

        $currentOccupancy = $this->application->getPrimaryPerson()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2018-01-01'),
                'application_id' => $this->application->id,
            ])
        );

        $currentAddress = $this->application->addresses()->save(
            Address::factory()->create([
                'street_number' => '6',
                'street_name' => 'Halton',
                'street_type' => 'St',
                'suburb' => 'Balcatta',
                'state' => 'Western Australia',
                'postcode' => '6021',
                'country' => 'Australia',
            ])
        );
        $currentAddress->occupancies()->save($currentOccupancy);

        $this->assertArrayNotHasKey('previous_address', IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray());
    }

    /** @test */
    public function it_does_not_return_previous_address_if_current_years_at_address_greater_than_3(): void
    {
        $this->application->getPrimaryPerson()->occupancies()->delete();

        $currentOccupancy = $this->application->getPrimaryPerson()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->current()->create([
                'start_date' => Date::parse('2018-01-01'),
                'application_id' => $this->application->id,
            ])
        );

        $previousOccupancy = $this->application->getPrimaryPerson()->occupancies()->save(
            Occupancy::factory()->ownerOccupied()->previous()->create([
                'start_date' => Date::parse('2013-01-01'),
                'end_date' => Date::parse('2020-03-01'),
                'application_id' => $this->application->id,
            ])
        );

        $currentAddress = $this->application->addresses()->save(
            Address::factory()->create([
                'street_number' => '6',
                'street_name' => 'Halton',
                'street_type' => 'St',
                'suburb' => 'Balcatta',
                'state' => 'Western Australia',
                'postcode' => '6021',
                'country' => 'Australia',
            ])
        );
        $currentAddress->occupancies()->save($currentOccupancy);

        $previousAddress = $this->application->addresses()->save(
            Address::factory()->create([
                'street_number' => '111',
                'street_name' => 'Haydn',
                'street_type' => 'Road',
                'suburb' => 'Payneham South',
                'state' => 'South Australia',
                'postcode' => '5070',
                'country' => 'Australia',
            ])
        );
        $previousAddress->occupancies()->save($previousOccupancy);

        $this->assertArrayNotHasKey('previous_address', IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray());
    }
}
