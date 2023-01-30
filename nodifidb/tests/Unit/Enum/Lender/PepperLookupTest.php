<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Values\Lookups\Pepper\ApplicantAssets;
use App\Nodifi\Enum\Values\Lookups\Pepper\AssetsCategory;
use App\Nodifi\Enum\Values\Lookups\Pepper\AssetsType;
use App\Nodifi\Enum\Values\Lookups\Pepper\BasicExpenses;
use App\Nodifi\Enum\Values\Lookups\Pepper\BikeType;
use App\Nodifi\Enum\Values\Lookups\Pepper\EmploymentsType;
use App\Nodifi\Enum\Values\Lookups\Pepper\Gender;
use App\Nodifi\Enum\Values\Lookups\Pepper\Income;
use App\Nodifi\Enum\Values\Lookups\Pepper\Liabilities;
use App\Nodifi\Enum\Values\Lookups\Pepper\LiabilitiesExpenses;
use App\Nodifi\Enum\Values\Lookups\Pepper\MaritalStatus;
use App\Nodifi\Enum\Values\Lookups\Pepper\OtherExpensesLiabilities;
use App\Nodifi\Enum\Values\Lookups\Pepper\OtherExpensesLiving;
use App\Nodifi\Enum\Values\Lookups\Pepper\ResidentialStatus;
use App\Nodifi\Enum\Values\Lookups\Pepper\State;
use App\Nodifi\Enum\Values\Lookups\Pepper\Status;
use App\Nodifi\Enum\Values\Lookups\Pepper\SupplierType;
use Spatie\Enum\Phpunit\EnumAssertions;

/**
 * @group Lenders
 */
class PepperLookupTest extends LookupTest
{
    /**
     * @test
     *
     * @dataProvider lenderLookupProvider
     */
    public function it_maps_ownership_status(string $key, string $enum)
    {
        foreach ($this->lookup($key) as $nodifi => $pepper) {
            EnumAssertions::assertSameEnum($enum::from($pepper), $enum::fromNodifi($nodifi));
        }
    }

    public function lenderLookupProvider(): array
    {
        return [
            'gender' => ['gender', Gender::class],
            'marital_status' => ['marital_status', MaritalStatus::class],
            'residential_status' => ['residential_status', ResidentialStatus::class],
            'state' => ['state', State::class],
            'employments_type' => ['employments_type', EmploymentsType::class],
            'status' => ['status', Status::class],
            'income' => ['income', Income::class],
            'basic_expenses' => ['basic_expenses', BasicExpenses::class],
            'other_expenses_living' => ['other_expenses_living', OtherExpensesLiving::class],
            'other_expenses_liabilities' => ['other_expenses_liabilities', OtherExpensesLiabilities::class],
            'applicant_assets' => ['applicant_assets', ApplicantAssets::class],
            'liabilities' => ['liabilities', Liabilities::class],
            'liabilities_expenses' => ['liabilities_expenses', LiabilitiesExpenses::class],
            'assets_category' => ['assets_category', AssetsCategory::class],
            'assets_type' => ['assets_type', AssetsType::class],
            'supplier_type' => ['supplier_type', SupplierType::class],
            'bike_type' => ['bike_type', BikeType::class],
        ];
    }
}
