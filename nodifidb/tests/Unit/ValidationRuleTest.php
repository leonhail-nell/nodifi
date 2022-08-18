<?php

namespace Tests\Unit;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ValidationRuleTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_a_laravel_validation_rule()
    {
        $this->assertTrue(
            FactoryHelpers::factory('validation-rules')->state('laravel')->make()->isLaravel()
        );

        $this->assertFalse(
            FactoryHelpers::factory('validation-rules')->state('related-required')->make()->isLaravel()
        );
    }
}
