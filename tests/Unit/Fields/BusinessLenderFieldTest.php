<?php

namespace Tests\Unit\Fields;

use App\DataTransferObjects\Lender\Business as LenderBusiness;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

class BusinessLenderFieldTest extends TenantedTestCase
{
    /** @test */
    public function it_handles_null_lender_field()
    {
        $business = Business::factory()->make([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);
        $this->assertNull($business->lender->pepper->industry);
        $this->assertNull($business->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $business = Business::factory()->make([
            'lender' => LenderBusiness::fromArray([
                'pepper' => [
                    'mainBusinessActivity' => 'testing things',
                ],
            ]),
        ]);

        $this->assertSame('testing things', $business->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $business = Business::factory()->create([
            'lender' => LenderBusiness::fromArray([
                'pepper' => [
                    'mainBusinessActivity' => 'testing things',
                ],
            ]),
        ]);

        $business->lender->pepper->mainBusinessActivity = 'testing different things';

        $this->assertSame('testing different things', $business->lender->pepper->mainBusinessActivity);

        $business->save();

        $this->assertSame('testing different things', $business->fresh()->lender->pepper->mainBusinessActivity);
    }

    /** @test */
    public function it_can_set_lender_field_null()
    {
        $business = Business::factory()->make([
            'lender' => LenderBusiness::fromArray([
                'pepper' => [
                    'mainBusinessActivity' => 'testing things',
                ],
            ]),
        ]);

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);

        $business->lender = null;
        $business->save();

        $this->assertInstanceOf(LenderBusiness::class, $business->lender);
        $this->assertNull($business->lender->pepper->mainBusinessActivity);
    }
}
