<?php

namespace Tests\Unit;

use App\Models\Application\Lender;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LenderTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_a_lender_by_quote_algorithm_slug()
    {
        /** @var \App\Models\Application\Lender $lender */
        $lender = FactoryHelpers::factory('lenders')->create();

        /** @var \App\Models\Application\LenderQuoteAlgorithm $algorithm */
        $algorithm = $lender->lenderQuoteAlgorithms()->save(
            FactoryHelpers::factory('lender-quote-algorithms')->make([
                'slug' => 'a-test-slug',
            ])
        );

        $this->assertTrue(Lender::fromQuoteAlgorithmSlug('a-test-slug')->is($lender));
    }

    /** @test */
    public function it_handles_non_existent_algorighm_slug()
    {
        $this->assertNull(Lender::fromQuoteAlgorithmSlug('non-existent'));
    }
}
