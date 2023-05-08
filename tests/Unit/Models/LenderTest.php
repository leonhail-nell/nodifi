<?php

namespace Tests\Unit\Models;

use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use Tests\TenantedTestCase;

class LenderTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_a_lender_by_quote_algorithm_slug(): void
    {
        /** @var \App\Models\Application\Lender $lender */
        $lender = Lender::factory()->create();

        $lender->lenderQuoteAlgorithms()->save(
            LenderQuoteAlgorithm::factory()->make([
                'slug' => 'a-test-slug',
            ])
        );

        $this->assertTrue(Lender::fromQuoteAlgorithmSlug('a-test-slug')->is($lender));
    }

    /** @test */
    public function it_handles_non_existent_algorighm_slug(): void
    {
        $this->assertNull(Lender::fromQuoteAlgorithmSlug('non-existent'));
    }
}
