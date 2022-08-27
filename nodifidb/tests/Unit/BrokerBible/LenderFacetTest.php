<?php

namespace Tests\Unit\BrokerBible;

use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * @group BrokerBible
 */
class LenderFacetTest extends TestCase
{
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    /** @test */
    public function a_lender_has_facets()
    {
        $lender = factory(Lender::class)->create();
        $lender->facets()->createMany([
            [],
            [],
        ]);

        $this->assertSame(2, $lender->facets()->count());

        $this->assertTrue(LenderFacet::first()->lender->is($lender));
    }

    /** @test */
    public function a_facet_is_not_duplicated()
    {
        $lender = factory(Lender::class)->create();
        $lender->facets()->create([
            'type' => 'age-of-vehicle',
            'applicant_type' => 'Consumer',
            'loan_type' => 'Secured',
        ]);

        $this->expectException(QueryException::class);

        $lender->facets()->create([
            'type' => 'age-of-vehicle',
            'applicant_type' => 'Consumer',
            'loan_type' => 'Secured',
        ]);
    }
}
