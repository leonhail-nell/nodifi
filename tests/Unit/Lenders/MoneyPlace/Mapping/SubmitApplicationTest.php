<?php

namespace Tests\Unit\Lenders\MoneyPlace\Mapping;

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\MoneyPlace\Enum\CovidImpact;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-MoneyPlace
 * @group Lenders-MoneyPlace-Mapping
 */
final class SubmitApplicationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_estimate_offer_payload(): void
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                SubmitApplication::fromApplication($this->traveler->getApplication())->toArray(),
                ['email']
            )
        );
    }

    /** @test */
    public function it_defaults_the_covid_impact_to_no_impact(): void
    {
        $submitApp = SubmitApplication::fromApplication($this->traveler->getApplication());

        $this->assertIsArray($submitApp->covidImpact);
        EnumAssertions::assertSameEnum(CovidImpact::noImpact(), $submitApp->covidImpact[0]);
    }

    /** @test */
    public function it_defaults_the_asset_type_to_car_when_secured(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => 'Asset Finance',
        ]);
        $submitApp = SubmitApplication::fromApplication($application);

        $this->assertSame('Car', $submitApp->assetType);
    }

    /** @test */
    public function it_correctly_computes_the_sum_of_assets(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->assets()->delete();
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->personalAccount()->create([
                'asset_value' => 54321,
            ])
        );
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->create([
                'kind_id' => (string) AssetKind::investmentProperty(),
                'asset_value' => 354210,
            ])
        );
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->create([
                'kind_id' => (string) AssetKind::superannuation(),
                'asset_value' => 12650,
            ])
        );
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->create([
                'kind_id' => (string) AssetKind::motorVehicle(),
                'asset_value' => 87546,
            ])
        );
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->create([
                'kind_id' => (string) AssetKind::homeContents(),
                'asset_value' => 322154,
            ])
        );
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->create([
                'kind_id' => (string) AssetKind::goodwillOfBusiness(),
                'asset_value' => 45216,
            ])
        );

        $submitApp = SubmitApplication::fromApplication($application)->toArray();

        $this->assertSame(54321, $submitApp['assets_savings']);
        $this->assertSame(354210, $submitApp['assets_property']);
        $this->assertSame(12650, $submitApp['assets_superannuation']);
        $this->assertSame(87546, $submitApp['assets_vehicles']);
        $this->assertSame(45216, $submitApp['assets_investments']);
        $this->assertSame(322154, $submitApp['assets_home_contents']);
    }

    /** @test */
    public function it_omits_asset_details_when_unsecured(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
        ]);
        $submitApp = SubmitApplication::fromApplication($application)->toArray();

        $this->assertArrayNotHasKey('asset_type', $submitApp);
        $this->assertArrayNotHasKey('asset_year', $submitApp);
        $this->assertArrayNotHasKey('asset_registration_number', $submitApp);
        $this->assertArrayNotHasKey('asset_registration_state', $submitApp);
        $this->assertArrayNotHasKey('asset_seller_company', $submitApp);
        $this->assertArrayNotHasKey('asset_seller_name', $submitApp);
        $this->assertArrayNotHasKey('asset_seller_phone', $submitApp);
        $this->assertArrayNotHasKey('asset_seller_email', $submitApp);
    }

    /** @test */
    public function it_correctly_sets_the_asset_details_when_secured(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases->first()->update([
            'year_of_manufacture' => '2021',
            'registration_number' => 'AA123Z',
            'registration_state' => 'South Australia',
            'lender' => [
                'moneyPlace' => [
                    'assetSellerCompany' => 'Company Group',
                ],
            ],
            'vendor_name' => 'possimus',
            'vendor_email' => 'vhoppe@yahoo.com',
            'vendor_phone' => '0484371494',
        ]);
        $submitApp = SubmitApplication::fromApplication($application)->toArray();

        $this->assertSame('Car', $submitApp['asset_type']);
        $this->assertSame('2021', $submitApp['asset_year']);
        $this->assertSame('AA123Z', $submitApp['asset_registration_number']);
        $this->assertSame('SA', $submitApp['asset_registration_state']);
        $this->assertSame('Company Group', $submitApp['asset_seller_company']);
        $this->assertSame('possimus', $submitApp['asset_seller_name']);
        $this->assertSame('0484371494', $submitApp['asset_seller_phone']);
        $this->assertSame('vhoppe@yahoo.com', $submitApp['asset_seller_email']);
    }

    /** @test */
    public function it_correctly_sets_the_asset_seller_name_and_asset_seller_email_when_vendor_known_is_yes(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases->first()->update([
            'vendor_name' => 'possimus',
            'vendor_email' => 'vhoppe@yahoo.com',
            'vendor_known' => 'Yes',
        ]);
        $submitApp = SubmitApplication::fromApplication($application)->toArray();

        $this->assertSame('possimus', $submitApp['asset_seller_name']);
        $this->assertSame('vhoppe@yahoo.com', $submitApp['asset_seller_email']);
    }

    /** @test */
    public function it_omits_the_asset_seller_name_and_asset_seller_email_when_vendor_known_is_yes(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases->first()->update([
            'vendor_name' => null,
            'vendor_email' => null,
            'vendor_known' => 'No',
        ]);
        $submitApp = SubmitApplication::fromApplication($application)->toArray();

        $this->assertArrayNotHasKey('asset_seller_name', $submitApp);
        $this->assertArrayNotHasKey('asset_seller_email', $submitApp);
    }

    /** @test */
    public function it_correctly_computes_the_sum_of_expenses_fixed(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->expenses->first->isLivingExpenses()->update([
            'living_food_and_clothing' => 265,
            'living_transport' => 123,
            'living_utilities_and_rates' => 200,
            'living_lifestyle' => 100,
            'living_tv_and_communications' => 100,
            'living_child_care_fees' => 100,
            'living_family_maintenance' => 100,
            'living_insurance' => 100,
            'living_education' => 100,
            'living_other_living_expenses' => 100,
        ]);

        $submitApp = SubmitApplication::fromApplication($application)->toArray();

        $this->assertSame(1288, $submitApp['expenses_fixed']);
    }
}
