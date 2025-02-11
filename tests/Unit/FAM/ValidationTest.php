<?php

namespace Tests\Unit\FAM;

use App\Models\Application\Field;
use App\Models\Application\Validation;
use App\Models\Application\ValidationRule;
use App\Models\Flex\Flow;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

/**
 * I'm not certian that this test provides much value as it is ultimately
 * justing Laravel's relationship methods in a somewhat convoluted way.
 * Nonetheless, it's been ported across to the modern test structure.
 */
#[Group('FAM')]
class ValidationTest extends TenantedTestCase
{
    public static function validationRelationshipProvider(): iterable
    {
        yield 'Validation rule' => [
            [Field::class, 'hasMany', 'validationRules'],
            [ValidationRule::class, 'belongsTo', 'field'],
        ];

        yield 'Validation' => [
            [Field::class, 'hasMany', 'validations'],
            [Validation::class, 'belongsTo', 'field'],
        ];

        yield 'Flow' => [
            [Field::class, 'belongsToMany', 'flows'],
            [Flow::class, 'belongsToMany', 'fields'],
        ];

        yield 'Validation rule flow' => [
            [ValidationRule::class, 'belongsToMany', 'flows'],
            [Flow::class, 'belongsToMany', 'validationRules'],
        ];
    }

    #[DataProvider('validationRelationshipProvider')]
    #[Test]
    public function it_validates_field_validation_rule_relationships(array $parentData, array $childData): void
    {
        [$parent, , $relationshipToChild] = $parentData;
        [$child, $childRelationshipType, $relationshipToParent] = $childData;

        $parents = $parent::factory()->count(2)->create();
        $children = $child::factory()->count(2)->create();

        // relationship
        $parentsChild = $parents->first()->$relationshipToChild()->save($children->first());

        // inverse-relationship
        if ($childRelationshipType == 'belongsToMany') {
            $children->last()->$relationshipToParent()->save($parents->last());
        } else {
            $children->last()->$relationshipToParent()->associate($parents->last())->save();
        }

        $childData = $child::make()->with($relationshipToParent)->find($children->last()->id);
        $childsParent = $childRelationshipType === 'belongsTo'
            ? $childData->{$relationshipToParent}
            : $childData->{$relationshipToParent}->first();

        $this->assertTrue($parentsChild->is($children->first()));
        $this->assertTrue($childsParent->is($parents->last()));
    }
}
