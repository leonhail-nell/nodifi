<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\AdditionalIndividualApplicant\Addresses as AdditionaIndvidualAddresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\PrimaryIndividualApplicant\Addresses as PrimaryIndividualAddresses;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class AddressesTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_address_for_primary_individual_applicant()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                PrimaryIndividualAddresses::fromModel($this->application->getPrimaryPerson())->toArray(),
                ['currentAddress.addressId', 'previousAddress.0.addressId']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_an_address_for_additional_individual_applicant()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                AdditionaIndvidualAddresses::fromModel($this->application->people->first->isNonPrimaryApplicant())->toArray(),
                ['currentAddress.addressId', 'previousAddress.0.addressId']
            )
        );
    }
}
