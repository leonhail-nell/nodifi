<?php

namespace Tests\Unit\Fields\Income;

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class PepperLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $income = Income::factory()->create([
            'nature_of_business' => null,
            'lender' => null,
        ]);

        $this->assertNull($income->lender->pepper->industry);
        $this->assertNull($income->lender->pepper->mainBusinessActivity);
        $this->assertNull($income->lender->pepper->previousIndustry);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $income = Income::factory()->make([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                ],
            ],
        ]);

        $this->assertSame('testing things', $income->lender->pepper->mainBusinessActivity);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $income->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::accommodationAndFoodServices(), $income->lender->pepper->previousIndustry);

        $this->assertMatchesJsonSnapshot($income->lender->pepper->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $income = Income::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                ],
            ],
        ]);

        $income->nature_of_business = 'testing different things';
        $income->lender->pepper->industry = IndustryType::mining();
        $income->lender->pepper->previousIndustry = IndustryType::manufacturing();

        EnumAssertions::assertSameEnum(IndustryType::mining(), $income->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::manufacturing(), $income->lender->pepper->previousIndustry);

        $this->assertSame('testing different things', $income->lender->pepper->mainBusinessActivity);

        $income->save();

        EnumAssertions::assertSameEnum(IndustryType::mining(), $income->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::manufacturing(), $income->lender->pepper->previousIndustry);

        $this->assertSame('testing different things', $income->fresh()->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $income = Income::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $income->lender->pepper->industry);
        EnumAssertions::assertSameEnum(IndustryType::accommodationAndFoodServices(), $income->lender->pepper->previousIndustry);

        $income->lender->pepper->industry = null;
        $income->lender->pepper->previousIndustry = null;

        $this->assertNull($income->lender->pepper->industry);
        $this->assertNull($income->lender->pepper->previousIndustry);

        $income->save();

        $this->assertNull($income->lender->pepper->industry);
        $this->assertNull($income->lender->pepper->previousIndustry);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $income = Income::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                    'previousIndustry' => IndustryType::accommodationAndFoodServices(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        $income->update([
            'nature_of_business' => null,
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);
        $this->assertNull($income->lender->pepper->industry);
        $this->assertNull($income->lender->pepper->mainBusinessActivity);
        $this->assertNull($income->lender->pepper->previousIndustry);
    }
}
