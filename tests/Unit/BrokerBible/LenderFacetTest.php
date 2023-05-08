<?php

namespace Tests\Unit\BrokerBible;

use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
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
    public function a_lender_has_facets(): void
    {
        $lender = Lender::factory()->create();
        $lender->facets()->createMany([
            [],
            [],
        ]);

        $this->assertSame(2, $lender->facets()->count());

        $this->assertTrue(LenderFacet::first()->lender->is($lender));
    }

    /** @test */
    public function a_facet_is_not_duplicated(): void
    {
        $lender = Lender::factory()->create();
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

    /** @test */
    public function it_excludes_facet_appendices(): void
    {
        LenderFacet::factory()->createMany([
            ['loan_type' => 'Other Income', 'type' => 'age-pension'],
            ['loan_type' => 'Secured', 'type' => 'asset-types'],
            ['loan_type' => null, 'type' => 'not-asset-types'],
            ['loan_type' => 'Low Doc', 'type' => 'abn-length'],
            ['loan_type' => 'No Doc', 'type' => 'credit-reference-required'],
        ]);

        tap(LenderFacet::excludeAppendices()->get(), function (Collection $queried) {
            $this->assertSame(2, $queried->count());

            $this->assertTrue($queried->contains('type', 'asset-types'));
            $this->assertTrue($queried->contains('type', 'not-asset-types'));

            $this->assertFalse($queried->contains('type', 'age-pension'));
            $this->assertFalse($queried->contains('type', 'abn-length'));
            $this->assertFalse($queried->contains('type', 'credit-reference-required'));
        });
    }

    /** @test */
    public function it_can_filter_by_appendix(): void
    {
        LenderFacet::factory()->createMany([
            ['loan_type' => 'Other Income', 'type' => 'age-pension'],
            ['loan_type' => 'Secured', 'type' => 'asset-types'],
            ['loan_type' => 'Unsecured', 'type' => 'bankruptcy'],
            ['loan_type' => 'Low Doc', 'type' => 'abn-length'],
            ['loan_type' => 'No Doc', 'type' => 'credit-reference-required'],
        ]);

        tap(LenderFacet::forAppendices(['Other Income', 'Unsecured', 'Low Doc', 'No Doc'])->get(), function (Collection $queried) {
            $this->assertSame(3, $queried->count());

            $this->assertTrue($queried->contains('type', 'age-pension'));
            $this->assertTrue($queried->contains('type', 'abn-length'));
            $this->assertTrue($queried->contains('type', 'credit-reference-required'));

            $this->assertFalse($queried->contains('type', 'asset-types'));
            $this->assertFalse($queried->contains('type', 'bankruptcy'));
        });
    }

    /** @test */
    public function it_omits_null_appendices_when_filtering(): void
    {
        LenderFacet::factory()->createMany([
            ['loan_type' => 'Other Income', 'type' => 'age-pension'],
            ['loan_type' => null, 'type' => 'asset-types'],
            ['loan_type' => 'Low Doc', 'type' => 'abn-length'],
            ['loan_type' => 'No Doc', 'type' => 'credit-reference-required'],
        ]);

        tap(LenderFacet::forAppendices(['Other Income', 'Low Doc', 'No Doc'])->get(), function (Collection $queried) {
            $this->assertSame(3, $queried->count());

            $this->assertTrue($queried->contains('type', 'age-pension'));
            $this->assertFalse($queried->contains('type', 'asset-types'));
        });
    }
}
