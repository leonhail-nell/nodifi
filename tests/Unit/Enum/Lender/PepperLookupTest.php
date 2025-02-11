<?php

namespace Tests\Unit\Enum\Lender;

use App\Lenders\Integrations\Pepper\Enum\Consumer\BasicExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\OtherExpenseType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TestCase;

#[Group('Lenders')]
class PepperLookupTest extends TestCase
{
    public static function fromNodifiFieldLookupProvider(): iterable
    {
        yield 'basic' => [BasicExpenseType::class, 'lender_pepper_living_basic', 'Basic'];

        yield 'lifestyle' => [BasicExpenseType::class, 'living_lifestyle', 'Basic'];

        yield 'clothing' => [BasicExpenseType::class, 'lender_pepper_living_clothing', 'Clothing'];

        yield 'travel' => [BasicExpenseType::class, 'lender_pepper_living_travel', 'Travel'];

        yield 'utilities' => [BasicExpenseType::class, 'lender_pepper_living_utilities', 'Utilities'];

        yield 'rates' => [BasicExpenseType::class, 'living_utilities_and_rates', 'Utilities'];

        yield 'tv and communications' => [BasicExpenseType::class, 'living_tv_and_communications', 'Entertainment'];

        yield 'child care' => [BasicExpenseType::class, 'living_child_care_fees', 'Fees'];

        yield 'education' => [BasicExpenseType::class, 'living_education', 'Fees'];

        yield 'home insurance' => [BasicExpenseType::class, 'lender_pepper_living_home_insurance', 'HomeInsurance'];

        yield 'vehicle insurance' => [BasicExpenseType::class, 'lender_pepper_living_vehicle_insurance', 'VehicleInsurance'];

        yield 'household' => [OtherExpenseType::class, 'lender_pepper_living_household', 'Household'];

        yield 'additional vehicle' => [OtherExpenseType::class, 'lender_pepper_living_additional_vehicle', 'AdditionalVehicleExpenses'];

        yield 'owner occupied' => [OtherExpenseType::class, 'lender_pepper_living_owner_occupied', 'OwnerOccupiedExpenses'];

        yield 'investment' => [OtherExpenseType::class, 'lender_pepper_living_investment', 'Investments'];

        yield 'life insurance' => [OtherExpenseType::class, 'lender_pepper_living_life_insurance', 'LifeInsurance'];

        yield 'medical' => [OtherExpenseType::class, 'lender_pepper_living_medical', 'Medical'];

        yield 'family maintenance' => [OtherExpenseType::class, 'living_family_maintenance', 'AlimonyPayment'];

        yield 'other expenses' => [OtherExpenseType::class, 'living_other_living_expenses', 'Other'];
    }

    #[DataProvider('fromNodifiFieldLookupProvider')]
    #[Test]
    public function it_correctly_maps_from_nodifi_field_lookup(string $enum, string $nodifi, string $pepper): void
    {
        EnumAssertions::assertSameEnum($enum::from($pepper), $enum::fromFieldNamed($nodifi));
    }
}
