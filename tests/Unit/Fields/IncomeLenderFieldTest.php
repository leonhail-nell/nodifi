<?php

namespace Tests\Unit\Fields;

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\Westpac\Enum\Industry;
use App\Models\Application\Income;
use Tests\TenantedTestCase;

class IncomeLenderFieldTest extends TenantedTestCase
{
    /** @test */
    public function it_handles_null_lender_field()
    {
        $income = Income::factory()->create([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);
        $this->assertNull($income->lender->westpac->industry);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $income = Income::factory()->make([
            'lender' => [
                'westpac' => [
                    'industry' => Industry::FinancialAssetBrokingServices,
                ],
            ],
        ]);

        $this->assertSame(Industry::FinancialAssetBrokingServices, $income->lender->westpac->industry);
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {
        $income = Income::factory()->create([
            'lender' => [
                'westpac' => [
                    'industry' => Industry::FinancialAssetBrokingServices,
                ],
            ],
        ]);

        $income->lender->westpac->industry = Industry::MiningAndServicesToMiningIndustry;

        $this->assertSame(Industry::MiningAndServicesToMiningIndustry, $income->lender->westpac->industry);

        $income->save();
        $income->fresh();

        $this->assertSame(Industry::MiningAndServicesToMiningIndustry, $income->lender->westpac->industry);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $income = Income::factory()->create([
            'lender' => [
                'westpac' => [
                    'industry' => Industry::FinancialAssetBrokingServices,
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);
        $this->assertSame(Industry::FinancialAssetBrokingServices, $income->lender->westpac->industry);

        $income->lender->westpac->industry = null;

        $this->assertNull($income->lender->westpac->industry);

        $income->save();
        $income->fresh();

        $this->assertNull($income->lender->westpac->industry);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $income = Income::factory()->create([
            'lender' => [
                'westpac' => [
                    'industry' => Industry::FinancialAssetBrokingServices,
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        $income->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);
        $this->assertNull($income->lender->westpac->industry);
    }
}
