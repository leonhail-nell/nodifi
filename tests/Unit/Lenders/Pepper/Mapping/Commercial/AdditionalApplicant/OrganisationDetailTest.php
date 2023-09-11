<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial\AdditionalApplicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\OrganisationDetail;
use App\Lenders\Integrations\Pepper\Enum\Commercial\Title;
use App\Lenders\Integrations\Pepper\Enum\Commercial\YesNo;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class OrganisationDetailTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_organisation_details(): void
    {
        $business = Business::factory()->create([
            'kind_id' => (string) BusinessKind::trust(),
            'abn_number' => '85661663681',
            'acn_number' => '280127683',
            'nature_of_business' => 'Test Business',
            'registered_business_name' => 'Quantum and Time Inc',
            'business_phone_number' => '0298765432',
            'date_registered_abn' => '2010-10-02',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                    'title' => Title::director,
                    'firstName' => 'The First Name',
                    'lastName' => 'The Last Name',
                    'mobile' => '0498765432',
                    'email' => 'the.email@test.com',
                    'isAuthorisedSignatory' => YesNo::yes,
                ],
            ],
        ]);

        $this->assertMatchesJsonSnapshot(
            OrganisationDetail::fromBusiness($business)->toArray()
        );
    }

    /** @test */
    public function it_ommits_authorised_signatory_details_to_null_if_not_authorised(): void
    {
        $business = Business::factory()->create([
            'kind_id' => (string) BusinessKind::trust(),
            'abn_number' => '85661663681',
            'acn_number' => '280127683',
            'nature_of_business' => 'Test Business',
            'registered_business_name' => 'Quantum and Time Inc',
            'business_phone_number' => '0298765432',
            'date_registered_abn' => '2010-10-02',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                    'title' => Title::director,
                    'firstName' => 'The First Name',
                    'lastName' => 'The Last Name',
                    'mobile' => '0498765432',
                    'email' => 'the.email@test.com',
                    'isAuthorisedSignatory' => YesNo::no,
                ],
            ],
        ]);

        $this->assertArrayNotHasKey('authorisedSignatoryDetails', OrganisationDetail::fromBusiness($business)->toArray());
    }
}
