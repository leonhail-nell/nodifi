<?php

namespace Tests\Unit\Lenders\MoneyPlace\Mapping;

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\EstimateOffer;
use App\Lenders\Integrations\MoneyPlace\Enum\AddressStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Lenders\Integrations\MoneyPlace\Enum\State;
use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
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
final class EstimateOfferTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_estimate_offer_payload(): void
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                EstimateOffer::fromApplication($this->traveler->getApplication())->toArray(),
                ['first_name', 'last_name', 'email'] // these need to be random values to avoid MoneyPlace's estimate caching
            )
        );
    }

    /** @test */
    public function it_defaults_the_channel_to_broker(): void
    {
        $estimateOffer = EstimateOffer::fromApplication($this->traveler->getApplication());

        EnumAssertions::assertSameEnum(Channel::broker(), $estimateOffer->channel);
    }

    /**
     * @test
     *
     * @dataProvider productProvider
     */
    public function it_correctly_sets_product(string $loanType, string $product): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => $loanType,
        ]);

        $estimateOffer = EstimateOffer::fromApplication($application);

        EnumAssertions::assertSameEnum(Product::$product(), $estimateOffer->product);
    }

    /** @test */
    public function it_maps_the_purpose_to_purchase_kind_when_secured_and_vehicle_condition_is_new(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => (string) LoanType::assetFinance(),
            'personal_loan_reason' => null,
        ]);
        $application->purchases->first()->update([
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'condition' => (string) Condition::new(),
        ]);
        $estimateOffer = EstimateOffer::fromApplication($application);

        EnumAssertions::assertSameEnum(Purpose::newCar(), $estimateOffer->purpose);
    }

    /** @test */
    public function it_maps_the_purpose_to_personal_loan_reason_when_unsecured(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
        ]);
        $estimateOffer = EstimateOffer::fromApplication($application);

        EnumAssertions::assertSameEnum(Purpose::homeImprovement(), $estimateOffer->purpose);
    }

    /** @test */
    public function it_maps_the_purpose_to_lender_field_purpose_when_loan_reason_is_other(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'personal_loan_reason' => (string) PersonalLoanReason::other(),
            'lender' => [
                'moneyPlace' => [
                    'purpose' => Purpose::debtConsolidation(),
                    'term' => 3,
                ],
            ],
        ]);
        $estimateOffer = EstimateOffer::fromApplication($application);

        EnumAssertions::assertSameEnum(Purpose::debtConsolidation(), $estimateOffer->purpose);
    }

    /** @test */
    public function it_correctly_computes_the_spouse_annual_income(): void
    {
        $application = $this->traveler->getApplication();
        $application->people->first->isNonPrimaryApplicant()->update([
            'marital_status' => (string) MaritalStatus::married(),
        ]);
        $application->people->first->isNonPrimaryApplicant()->incomes()->delete();

        $application->people->first->isNonPrimaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'net_monthly_amount' => 12546.0,
            ])
        )->application()->associate($application)->save();

        $estimateOffer = EstimateOffer::fromApplication($application)->toArray();

        $this->assertSame(150552, $estimateOffer['spouse_annual_income']);
    }

    /** @test */
    public function it_sets_no_driver_license_to_true_when_person_has_no_drivers_license(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->update([
            'drivers_licence_state' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_number' => null,
            'drivers_licence_card_number' => null,
        ]);

        $estimateOffer = EstimateOffer::fromApplication($application);

        $this->assertTrue($estimateOffer->noDriversLicense);
        $this->assertNull($estimateOffer->licenceNumber);
        $this->assertNull($estimateOffer->licenceState);
        $this->assertNull($estimateOffer->licenceCardNumber);
        $this->assertTrue($estimateOffer->noDriversLicenceCardNumber);
    }

    /** @test */
    public function it_sets_no_driver_license_to_false_when_person_has_drivers_license(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->update([
            'drivers_licence_state' => 'Queensland',
            'drivers_licence_expiry' => '2026-01-01',
            'drivers_licence_number' => 'MP0001',
            'drivers_licence_card_number' => '2',
        ]);

        $estimateOffer = EstimateOffer::fromApplication($application);

        $this->assertFalse($estimateOffer->noDriversLicense);
        $this->assertSame('MP0001', $estimateOffer->licenceNumber);
        EnumAssertions::assertSameEnum(State::qld(), $estimateOffer->licenceState);
        $this->assertSame('2', $estimateOffer->licenceCardNumber);
        $this->assertFalse($estimateOffer->noDriversLicenceCardNumber);
    }

    /** @test */
    public function it_sets_no_driver_license_to_true_when_drivers_license_state_is_outside_australia(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->update([
            'drivers_licence_state' => 'Outside Australia',
            'drivers_licence_expiry' => '2026-01-01',
            'drivers_licence_number' => 'MP0001',
            'drivers_licence_card_number' => '2',
        ]);

        $estimateOffer = EstimateOffer::fromApplication($application);

        $this->assertTrue($estimateOffer->noDriversLicense);
        $this->assertNull($estimateOffer->licenceNumber);
        $this->assertNull($estimateOffer->licenceState);
        $this->assertNull($estimateOffer->licenceCardNumber);
        $this->assertTrue($estimateOffer->noDriversLicenceCardNumber);
    }

    /** @test */
    public function it_correctly_computes_the_sum_of_assets_and_liabilities(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->assets()->delete();
        $application->primaryApplicant()->liabilities()->delete();
        $application->primaryApplicant()->assets()->save(
            Asset::factory()->personalAccount()->create([
                'asset_value' => 54321,
            ])
        );
        $application->primaryApplicant()->liabilities()->save(
            Liability::factory()->creditCard()->create([
                'amount_owing' => 10000,
            ])
        );
        $application->primaryApplicant()->liabilities()->save(
            Liability::factory()->create([
                'kind_id' => (string) LiabilityKind::unsecuredPersonalLoan(),
                'amount_owing' => 25430,
            ])
        );

        $estimateOffer = EstimateOffer::fromApplication($application)->toArray();

        $this->assertSame(54321, $estimateOffer['savings']);
        $this->assertSame(10000, $estimateOffer['credit_card_balance']);
        $this->assertSame(25430, $estimateOffer['personal_loan_balance']);
    }

    /** @test */
    public function it_sets_the_asset_details_to_null_when_unsecured(): void
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
        ]);
        $estimateOffer = EstimateOffer::fromApplication($application);

        $this->assertNull($estimateOffer->assetPurchaseType);
        $this->assertNull($estimateOffer->assetYear);
    }

    /** @test */
    public function it_correctly_sets_the_asset_details_when_secured(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'sale_type' => (string) SaleType::dealer(),
            'loan_type' => (string) LoanType::assetFinance(),
            'personal_loan_reason' => null,
        ]);
        $application->purchases->first()->update([
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'year_of_manufacture' => 2021,
        ]);
        $estimateOffer = EstimateOffer::fromApplication($application);

        EnumAssertions::assertSameEnum(AssetPurchaseType::dealer(), $estimateOffer->assetPurchaseType);
        $this->assertSame(2021, $estimateOffer->assetYear);
    }

    /**
     * @test
     *
     * @dataProvider assetYearProvider
     */
    public function it_correctly_sets_asset_year_between_2000_2021(int $year, int $expected): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => (string) LoanType::assetFinance(),
            'personal_loan_reason' => null,
        ]);
        $application->purchases->first()->update([
            'year_of_manufacture' => $year,
        ]);
        $estimateOffer = EstimateOffer::fromApplication($application);

        $this->assertSame($expected, $estimateOffer->assetYear);
    }

    /** @test */
    public function it_correctly_computes_the_net_annual_income(): void
    {
        $application = $this->traveler->getApplication();
        $application->primaryApplicant()->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'net_monthly_amount' => 12345.0,
            ])
        )->application()->associate($application)->save();

        $estimateOffer = EstimateOffer::fromApplication($application)->toArray();

        $this->assertSame(148140, $estimateOffer['net_annual_income']);
    }

    /** @test */
    public function it_correctly_sets_the_employment_details_for_payg_employment(): void
    {
        $application = $this->traveler->getApplication();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'employment_job_status' => 'Full-Time',
                'net_monthly_amount' => '43000',
                'start_date' => '2016-08-01',
            ])
        );

        $submitApp = EstimateOffer::fromApplication($application)->toArray();

        $this->assertSame('full time', $submitApp['employment']);
        $this->assertSame(516000, $submitApp['net_annual_income']);
        $this->assertSame(83, $submitApp['employment_months']);
    }

    /** @test */
    public function it_correctly_sets_the_employment_details_for_self_employed(): void
    {
        $application = $this->traveler->getApplication();
        $application->incomes()->delete();

        $application->primaryApplicant()->incomes()->save(
            Income::factory()->currentSelfEmployed()->create([
                'business_name' => 'Self Employed Business',
                'employment_job_status' => 'Self-Employed - Sole-Trader',
                'net_monthly_amount' => '43000',
                'start_date' => '2016-08-01',
                'end_date' => null,
            ])
        );

        $submitApp = EstimateOffer::fromApplication($application)->toArray();

        $this->assertSame('self employed', $submitApp['employment']);
        $this->assertSame(516000, $submitApp['net_annual_income']);
        $this->assertSame(83, $submitApp['employment_months']);
    }

    /**
     * @test
     *
     * @dataProvider addressStatusProvider
     */
    public function it_returns_correct_enums_for_address_status(
        string $enum,
        string $occupancyType
    ): void {
        $application = $this->traveler->getApplication();
        $application->getPrimaryPerson()->occupancies()->delete();

        $currentOccupancy = $application->getPrimaryPerson()->occupancies()->save(
            Occupancy::factory()->current()->create([
                'residential_situation' => $occupancyType,
                'application_id' => $application->id,
            ])
        );

        $currentAddress = $application->addresses()->save(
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

        EnumAssertions::assertSameEnum(AddressStatus::$enum(), EstimateOffer::fromApplication($application)->addressStatus);
    }

    public function productProvider(): array
    {
        return [
            'Secured' => ['Asset Finance', 'secured'],
            'Unsecured' => ['Unsecured', 'unsecured'],
        ];
    }

    public function assetYearProvider(): array
    {
        return [
            '1996' => [1996, 2000],
            '2000' => [2000, 2000],
            '2015' => [2015, 2015],
            '2023' => [2023, 2021],
        ];
    }

    public function addressStatusProvider(): array
    {
        return [
            'homeOwnerWithMortgage' => ['home owner with mortgage', 'Mortgage - Owner Occupied'],
            'homeOwnerWithoutMortgage' => ['home owner without mortgage', 'Own Outright'],
            'renting' => ['renting', 'Renter - Agent'],
        ];
    }
}
