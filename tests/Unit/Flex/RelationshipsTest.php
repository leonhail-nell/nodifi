<?php

namespace Tests\Unit\Flex;

use App\Models\Flex\Block;
use App\Models\Flex\Component;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use App\Models\Flex\Space;
use App\Models\Flex\Step;
use App\Models\Flex\Subscription;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Flex')]
class RelationshipsTest extends TenantedTestCase
{
    public static function inverseRelationshipProvider(): array
    {
        return [
            'Flows and Steps' => [
                ['flow', 'slug', Flow::class],
                ['steps', 'name', Step::class],
            ],

            'Layouts and Steps' => [
                ['layout', 'name', Layout::class],
                ['steps', 'name', Step::class],
            ],

            'Steps and Blocks' => [
                ['step', 'name', Step::class],
                ['blocks', 'id', Block::class],
            ],

            'Blocks and Spaces' => [
                ['space', 'name', Space::class],
                ['blocks', 'id', Block::class],
            ],

            'Blocks and Components' => [
                ['component', 'name', Component::class],
                ['blocks', 'id', Block::class],
            ],
        ];
    }

    public static function relationshipProvider(): array
    {
        return array_merge(static::inverseRelationshipProvider(), [
            'Layouts and Spaces' => [
                ['layouts', 'name', Layout::class],
                ['spaces', 'name', Space::class],
            ],

            'Blocks and Subscriptions' => [
                ['blocks', 'id', Block::class],
                ['subscriptions', 'name', Subscription::class],
            ],

            'Subscriptions and Blocks' => [
                ['subscriptions', 'name', Subscription::class],
                ['blocks', 'id', Block::class],
            ],
        ]);
    }

    #[DataProvider('relationshipProvider')]
    #[Test]
    public function it_correctly_relates_resources(array $parent, array $child): void
    {
        [$parentRelationship, $parentField, $parentModel] = $parent;
        [$childRelationship, $childField, $childModel] = $child;

        $parent = $parentModel::factory()->create();

        $child = $parent->{$childRelationship}()->save(
            $childModel::factory()->make()
        );

        $this->assertTrue(
            $child->is($parent->{$childRelationship}()->firstWhere($childField, $child->{$childField}))
        );

        $this->assertTrue(
            $parent->is($child->{$parentRelationship}()->firstWhere($parentField, $parent->{$parentField}))
        );
    }

    #[DataProvider('inverseRelationshipProvider')]
    #[Test]
    public function it_correctly_associates_resources(array $child, array $parent): void
    {
        [$parentRelationship, $parentField, $parentModel] = $parent;
        [$childRelationship, $childField, $childModel] = $child;

        $parent = $parentModel::factory()->create();

        $child = $childModel::factory()->create();

        $parent->{$childRelationship}()->associate($child)->save();

        $this->assertTrue(
            $parent->is($child->{$parentRelationship}()->firstWhere($parentField, $parent->{$parentField}))
        );

        $this->assertTrue(
            $child->is($parent->{$childRelationship}()->firstWhere($childField, $child->{$childField}))
        );
    }
}
