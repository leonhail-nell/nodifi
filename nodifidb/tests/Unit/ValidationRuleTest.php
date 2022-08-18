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

    /** @test */
    public function it_identifies_the_field_rule_name()
    {
        /** @var \App\Models\Application\ValidationRule $rule */
        $rule = FactoryHelpers::factory('validation-rules')->create([
            'field_id' => FactoryHelpers::factory('fields')->create([
                'name' => 'some_kind_of_rule',
            ])->id,
        ]);

        $this->assertSame('some-kind-of-rule', $rule->validation_field_name);
    }
}
