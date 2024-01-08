<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\SoleTrader;
use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods;
use App\Lenders\Integrations\FinanceOne\Enum\IncomeType;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\MocksSnowflakes;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class SoleTraderTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;
    use MocksSnowflakes;

    /** @test */
    public function it_correctly_maps_the_sole_trader()
    {
        $soleTrader = SoleTrader::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $soleTrader,
                ['residential.postal.address']
            )
        );
    }

    /** @test */
    public function it_always_set_the_marine_license_to_empty_array()
    {
        $soleTrader = SoleTrader::fromPerson($this->application->getPrimaryPerson());

        $this->assertIsArray($soleTrader->licence->marineLicences);
        $this->assertEmpty($soleTrader->licence->marineLicences);
    }

    /** @test */
    public function it_correctly_maps_the_contact_methods_of_sole_trader()
    {
        $soleTrader = SoleTrader::fromPerson($this->application->getPrimaryPerson());

        $this->assertSame(ContactMethods::mobilePhone(), $soleTrader->personal->contactMethods[0]->type);
        $this->assertSame('0413688492', $soleTrader->personal->contactMethods[0]->value->value);

    }

    /** @test */
    public function it_correctly_maps_the_sole_traders_income()
    {
        $director = SoleTrader::fromPerson($this->application->getPrimaryPerson());

        $this->assertSame(IncomeType::paygIncome(), $director->incomes[0]->type);
        $this->assertEquals(Money::make(119442.00), $director->incomes[0]->value);
    }

    /** @test */
    public function it_can_access_lender_fields()
    {
        $person = $this->application->getPrimaryPerson();

        $this->assertFalse($person->lender->financeOne->isExistingClient);
        $this->assertFalse($person->lender->financeOne->otherHasCircumstancesChanging);
        $this->assertFalse($person->lender->financeOne->driversLicenceHasSpecialRestriction);

        EnumAssertions::assertSameEnum(LicenceClass::personalWatercraft(), $person->lender->financeOne->driversLicenceClass);
        EnumAssertions::assertSameEnum(LicenceType::learner(), $person->lender->financeOne->driversLicenceType);

        $this->assertStringContainsString($person->lender->financeOne->otherChangeInformation, 'Sample details');
        $this->assertStringContainsString($person->lender->financeOne->creditHistory, 'A brief history');
    }

}
