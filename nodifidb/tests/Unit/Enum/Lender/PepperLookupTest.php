<?php

namespace Tests\Unit\Enum\Lender;

use App\Lenders\Integrations\Pepper\Enum\ApplicantAssetType;
use App\Lenders\Integrations\Pepper\Enum\AssetType;
use App\Lenders\Integrations\Pepper\Enum\BasicExpenseType;
use App\Lenders\Integrations\Pepper\Enum\BikeType;
use App\Lenders\Integrations\Pepper\Enum\EmploymentType;
use App\Lenders\Integrations\Pepper\Enum\Gender;
use App\Lenders\Integrations\Pepper\Enum\IncomeType;
use App\Lenders\Integrations\Pepper\Enum\LiabilitiesExpenses;
use App\Lenders\Integrations\Pepper\Enum\LiabilityType;
use App\Lenders\Integrations\Pepper\Enum\MaritalStatus;
use App\Lenders\Integrations\Pepper\Enum\OtherExpensesLiabilities;
use App\Lenders\Integrations\Pepper\Enum\OtherExpenseType;
use App\Lenders\Integrations\Pepper\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\Status;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use Spatie\Enum\Phpunit\EnumAssertions;

/**
 * @group Lenders
 */
class PepperLookupTest extends LookupTest
{
    /**
     * @test
     *
     * @dataProvider fromNodifiLookupProvider
     */
    public function it_correctly_maps_from_nodifi_lookup(string $key, string $enum)
    {
        foreach ($this->lookup($key) as $nodifi => $pepper) {
            EnumAssertions::assertSameEnum(
                $enum::from($pepper),
                $enum::fromNodifi($nodifi)
            );
        }
    }

    /**
     * @test
     *
     * @dataProvider fromNodifiFieldLookupProvider
     */
    public function it_correctly_maps_from_nodifi_field_lookup(string $key, string $enum)
    {
        foreach ($this->lookup($key) as $field => $pepper) {
            EnumAssertions::assertSameEnum($enum::from($pepper), $enum::fromFieldNamed($field));
        }
    }

    public function fromNodifiLookupProvider(): array
    {
        return [
            'gender' => ['gender', Gender::class],
            'marital_status' => ['marital_status', MaritalStatus::class],
            'residential_status' => ['residential_status', ResidentialStatus::class],
            'state' => ['state', State::class],
            'employments_type' => ['employments_type', EmploymentType::class],
            'status' => ['status', Status::class],
            'income' => ['income', IncomeType::class],
            'other_expenses_liabilities' => ['other_expenses_liabilities', OtherExpensesLiabilities::class],
            'applicant_assets' => ['applicant_assets', ApplicantAssetType::class],
            'liabilities' => ['liabilities', LiabilityType::class],
            'liabilities_expenses' => ['liabilities_expenses', LiabilitiesExpenses::class],
            'assets_type' => ['assets_type', AssetType::class],
            'supplier_type' => ['supplier_type', SupplierType::class],
            'bike_type' => ['bike_type', BikeType::class],
        ];
    }

    public function fromNodifiFieldLookupProvider(): array
    {
        return [
            'basic_expenses' => ['basic_expenses', BasicExpenseType::class],
            'other_expenses_living' => ['other_expenses_living', OtherExpenseType::class],
        ];
    }
}
