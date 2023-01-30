<?php

namespace Tests\Unit\FAM;

use App\Http\Helpers\JsonApi\Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * I'm not certian that this test provides much value as it is ultimately
 * justing Laravel's relationship methods in a somewhat convoluted way.
 * Nonetheless, it's been ported across to the modern test structure.
 *
 * @group FAM
 */
class ValidationTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider validationRelationshipProvider
     */
    public function it_validates_field_validation_rule_relationships(array $parentData, array $childData)
    {
        [$parent, , $relationshipToChild] = $parentData;
        [$child, $childRelationshipType, $relationshipToParent] = $childData;

        $parents = FactoryHelpers::factory($parent)->times(2)->create();
        $children = FactoryHelpers::factory($child)->times(2)->create();

        // relationship
        $parentsChild = $parents->first()->$relationshipToChild()->save($children->first());

        // inverse-relationship
        if ($childRelationshipType == 'belongsToMany') {
            $children->last()->$relationshipToParent()->save($parents->last());
        } else {
            $children->last()->$relationshipToParent()->associate($parents->last())->save();
        }

        $childData = Resources::getModel($child)::with($relationshipToParent)->find($children->last()->id);
        $childsParent = $childRelationshipType === 'belongsTo'
            ? $childData->{$relationshipToParent}
            : $childData->{$relationshipToParent}->first();

        $this->assertTrue($parentsChild->is($children->first()));
        $this->assertTrue($childsParent->is($parents->last()));
    }

    public function validationRelationshipProvider(): iterable
    {
        yield 'Validation rule' => [
            ['fields', 'hasMany', 'validationRules'],
            ['validation-rules', 'belongsTo', 'field'],
        ];

        yield 'Validation' => [
            ['fields', 'hasMany', 'validations'],
            ['validations', 'belongsTo', 'field'],
        ];

        yield 'Flow' => [
            ['fields', 'belongsToMany', 'flows'],
            ['flows', 'belongsToMany', 'fields'],
        ];

        yield 'Validation rule flow' => [
            ['validation-rules', 'belongsToMany', 'flows'],
            ['flows', 'belongsToMany', 'validationRules'],
        ];
    }
}
