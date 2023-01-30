<?php

namespace Tests\Unit\Flex;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Flex
 */
class RelationshipsTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider relationshipProvider
     */
    public function it_correctly_relates_resources(array $parent, array $child)
    {
        [$parentResource, $parentRelationship, $parentField] = $parent;
        [$childResource, $childRelationship, $childField] = $child;

        $parent = FactoryHelpers::factory($parentResource)->create();

        $child = $parent->{$childRelationship}()->save(
            FactoryHelpers::factory($childResource)->make()
        );

        $this->assertTrue(
            $child->is($parent->{$childRelationship}()->firstWhere($childField, $child->{$childField}))
        );

        $this->assertTrue(
            $parent->is($child->{$parentRelationship}()->firstWhere($parentField, $parent->{$parentField}))
        );
    }

    /**
     * @test
     *
     * @dataProvider inverseRelationshipProvider
     */
    public function it_correctly_associates_resources(array $child, array $parent)
    {
        [$parentResource, $parentRelationship, $parentField] = $parent;
        [$childResource, $childRelationship, $childField] = $child;

        $parent = FactoryHelpers::factory($parentResource)->create();

        $child = FactoryHelpers::factory($childResource)->create();

        $parent->{$childRelationship}()->associate($child)->save();

        $this->assertTrue(
            $parent->is($child->{$parentRelationship}()->firstWhere($parentField, $parent->{$parentField}))
        );

        $this->assertTrue(
            $child->is($parent->{$childRelationship}()->firstWhere($childField, $child->{$childField}))
        );
    }

    public function inverseRelationshipProvider(): array
    {
        return [
            'Flows and Steps' => [
                ['flows', 'flow', 'slug'],
                ['steps', 'steps', 'name'],
            ],

            'Layouts and Steps' => [
                ['layouts', 'layout', 'name'],
                ['steps', 'steps', 'name'],
            ],

            'Steps and Blocks' => [
                ['steps', 'step', 'name'],
                ['blocks', 'blocks', 'id'],
            ],

            'Blocks and Spaces' => [
                ['spaces', 'space', 'name'],
                ['blocks', 'blocks', 'id'],
            ],

            'Blocks and Components' => [
                ['components', 'component', 'name'],
                ['blocks', 'blocks', 'id'],
            ],
        ];
    }

    public function relationshipProvider(): array
    {
        return array_merge($this->inverseRelationshipProvider(), [
            'Layouts and Spaces' => [
                ['layouts', 'layouts', 'name'],
                ['spaces', 'spaces', 'name'],
            ],

            'Blocks and Subscriptions' => [
                ['blocks', 'blocks', 'id'],
                ['subscriptions', 'subscriptions', 'name'],
            ],

            'Subscriptions and Blocks' => [
                ['subscriptions', 'subscriptions', 'name'],
                ['blocks', 'blocks', 'id'],
            ],
        ]);
    }
}
