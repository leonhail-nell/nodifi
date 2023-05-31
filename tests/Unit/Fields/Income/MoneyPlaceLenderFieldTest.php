<?php

namespace Tests\Unit\Fields\Income;

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\MoneyPlace\Enum\Industry;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class MoneyPlaceLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $income = Income::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($income->lender->moneyPlace->covidWfh);
        $this->assertNull($income->lender->moneyPlace->primaryPermanent);
        $this->assertNull($income->lender->moneyPlace->primaryHours);
        $this->assertNull($income->lender->moneyPlace->previousIndustry);
        $this->assertNull($income->lender->moneyPlace->primaryIndustry);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $income = Income::factory()->make([
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'previousIndustry' => Industry::bankingFinancialServices(),
                    'primaryIndustry' => Industry::administrationOfficeSupport(),
                ],
            ],
        ]);

        $this->assertFalse($income->lender->moneyPlace->covidWfh);
        $this->assertTrue($income->lender->moneyPlace->primaryPermanent);
        $this->assertTrue($income->lender->moneyPlace->primaryHours);

        EnumAssertions::assertSameEnum(Industry::administrationOfficeSupport(), $income->lender->moneyPlace->primaryIndustry);
        EnumAssertions::assertSameEnum(Industry::bankingFinancialServices(), $income->lender->moneyPlace->previousIndustry);

        $this->assertMatchesJsonSnapshot($income->lender->moneyPlace->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $income = Income::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'previousIndustry' => Industry::bankingFinancialServices(),
                    'primaryIndustry' => Industry::administrationOfficeSupport(),
                ],
            ],
        ]);

        $income->lender->moneyPlace->covidWfh = true;
        $income->lender->moneyPlace->primaryPermanent = false;
        $income->lender->moneyPlace->primaryHours = false;
        $income->lender->moneyPlace->primaryIndustry = Industry::consultingStrategy();
        $income->lender->moneyPlace->previousIndustry = Industry::farmingAnimalsConservation();

        EnumAssertions::assertSameEnum(Industry::consultingStrategy(), $income->lender->moneyPlace->primaryIndustry);
        $this->assertTrue($income->lender->moneyPlace->covidWfh);
        $this->assertFalse($income->lender->moneyPlace->primaryPermanent);
        $this->assertFalse($income->lender->moneyPlace->primaryHours);

        $income->save();

        EnumAssertions::assertSameEnum(Industry::consultingStrategy(), $income->lender->moneyPlace->primaryIndustry);
        EnumAssertions::assertSameEnum(Industry::farmingAnimalsConservation(), $income->lender->moneyPlace->previousIndustry);

        tap($income->fresh(), function (Income $income) {
            $this->assertTrue($income->lender->moneyPlace->covidWfh);
            $this->assertFalse($income->lender->moneyPlace->primaryPermanent);
            $this->assertFalse($income->lender->moneyPlace->primaryHours);
        });
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $income = Income::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'previousIndustry' => Industry::bankingFinancialServices(),
                    'primaryIndustry' => Industry::administrationOfficeSupport(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        EnumAssertions::assertSameEnum(Industry::administrationOfficeSupport(), $income->lender->moneyPlace->primaryIndustry);

        $income->lender->moneyPlace->primaryIndustry = null;

        $this->assertNull($income->lender->moneyPlace->primaryIndustry);

        $income->save();

        $this->assertNull($income->lender->moneyPlace->primaryIndustry);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $income = Income::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'covidWfh' => false,
                    'primaryPermanent' => true,
                    'primaryHours' => true,
                    'previousIndustry' => Industry::bankingFinancialServices(),
                    'primaryIndustry' => Industry::administrationOfficeSupport(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        $income->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(Lenderincome::class, $income->lender);
        $this->assertNull($income->lender->moneyPlace->covidWfh);
        $this->assertNull($income->lender->moneyPlace->primaryPermanent);
        $this->assertNull($income->lender->moneyPlace->primaryHours);
        $this->assertNull($income->lender->moneyPlace->primaryIndustry);
        $this->assertNull($income->lender->moneyPlace->previousIndustry);
    }
}
