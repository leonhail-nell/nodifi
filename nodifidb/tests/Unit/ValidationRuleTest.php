<?php

namespace Tests\Unit;

use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use Tests\TenantedTestCase;

class ValidationRuleTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_a_laravel_validation_rule()
    {
        $this->assertTrue(
            factory(ValidationRule::class)->state('laravel')->make()->isLaravel()
        );

        $this->assertFalse(
            factory(ValidationRule::class)->state('related-required')->make()->isLaravel()
        );
    }

    /** @test */
    public function it_identifies_the_field_rule_name()
    {
        /** @var \App\Models\Application\ValidationRule $rule */
        $rule = factory(ValidationRule::class)->create([
            'field_id' => factory(Field::class)->create([
                'name' => 'some_kind_of_rule',
            ])->id,
        ]);

        $this->assertSame('some-kind-of-rule', $rule->validation_field_name);
    }
}
