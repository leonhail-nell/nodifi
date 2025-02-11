<?php

namespace Tests\Unit\Models;

use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class ValidationRuleTest extends TenantedTestCase
{
    #[Test]
    public function it_identifies_a_laravel_validation_rule(): void
    {
        $this->assertTrue(
            ValidationRule::factory()->laravel()->make()->isLaravel()
        );

        $this->assertFalse(
            ValidationRule::factory()->relatedRequired()->make()->isLaravel()
        );
    }

    #[Test]
    public function it_identifies_the_field_rule_name(): void
    {
        /** @var \App\Models\Application\ValidationRule $rule */
        $rule = ValidationRule::factory()->create([
            'field_id' => Field::factory()->create([
                'name' => 'some_kind_of_rule',
            ])->id,
        ]);

        $this->assertSame('some-kind-of-rule', $rule->validation_field_name);
    }
}
