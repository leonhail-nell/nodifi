<?php

namespace Tests\Unit\Fields\Business;

use App\DataTransferObjects\Lender\Business as LenderBusiness;
use App\Lenders\Integrations\Pepper\Enum\IndustryType;
use App\Models\Application\Business;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class PepperLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $business = Business::factory()->create([
            'nature_of_business' => null,
            'lender' => null,
        ]);

        $this->assertNull($business->lender->pepper->industry);
        $this->assertNull($business->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $business = Business::factory()->make([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

        $this->assertSame('testing things', $business->lender->pepper->mainBusinessActivity);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $business->lender->pepper->industry);

        $this->assertMatchesJsonSnapshot($business->lender->pepper->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $business = Business::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

        $business->nature_of_business = 'testing different things';
        $business->lender->pepper->industry = IndustryType::mining();

        EnumAssertions::assertSameEnum(IndustryType::mining(), $business->lender->pepper->industry);
        $this->assertSame('testing different things', $business->lender->pepper->mainBusinessActivity);

        $business->save();

        EnumAssertions::assertSameEnum(IndustryType::mining(), $business->lender->pepper->industry);
        $this->assertSame('testing different things', $business->fresh()->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $business = Business::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);

        EnumAssertions::assertSameEnum(IndustryType::financialAndInsuranceServices(), $business->lender->pepper->industry);

        $business->lender->pepper->industry = null;

        $this->assertNull($business->lender->pepper->industry);

        $business->save();

        $this->assertNull($business->lender->pepper->industry);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $business = Business::factory()->create([
            'nature_of_business' => 'testing things',
            'lender' => [
                'pepper' => [
                    'industry' => IndustryType::financialAndInsuranceServices(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);

        $business->update([
            'nature_of_business' => null,
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);
        $this->assertNull($business->lender->pepper->mainBusinessActivity);
    }
}
