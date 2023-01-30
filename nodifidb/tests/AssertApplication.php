<?php

namespace Tests;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use PHPUnit\Framework\Assert;

class AssertApplication
{
    protected array $application;

    public function __construct(array $application)
    {
        $this->application = $application;
    }

    /**
     * Test whether the application has a matchind ID in the given HasMany relationship.
     *
     * @throws \PHPUnit\Framework\ExpectationFailedException
     */
    public function hasRelationship(int $id, string $relation)
    {
        Assert::assertNotNull(
            Arr::where(
                Arr::get($this->application, "data.relationships.{$relation}.data"),
                fn ($relationship) => $relationship['id'] == $id
            )
        );
    }

    /**
     * Test whether the application has the corresponding related entities in the given HasMany relationship.
     *
     *
     * @param  int[]  $related
     * @param  string  $relation
     *
     * @throws \PHPUnit\Framework\ExpectationFailedException
     */
    public function hasRelated(array $related, string $relation)
    {
        Assert::assertCount(
            count($related),
            Arr::get($this->application, "data.relationships.{$relation}.data"),
        );

        Assert::assertEmpty(
            Collection::make(Arr::get($this->application, "data.relationships.{$relation}.data"))->pluck('id')->diff($related)
        );
    }

    /**
     * Test whether or not the given application relationship exists.
     *
     * @throws \PHPUnit\Framework\ExpectationFailedException
     */
    public function hasRelation(string $relation)
    {
        Assert::assertArrayHasKey($relation, Arr::get($this->application, 'data.relationships'));

        tap(Arr::get($this->application, "data.relationships.{$relation}"), function ($resource) {
            Assert::assertTrue(Arr::has($resource, ['data.type', 'data.id']));
        });
    }

    /**
     * Test whether the application has the corresponding number of related resources.
     *
     * @throws \PHPUnit\Framework\ExpectationFailedException
     */
    public function hasRelatedCount(int $count, string $relationship)
    {
        Assert::assertArrayHasKey($relationship, Arr::get($this->application, 'data.relationships'));

        Assert::assertCount(
            $count,
            Arr::get($this->application, "data.relationships.{$relationship}.data")
        );
    }

    /**
     * Test whether the application has a matching related HasOne relationship.
     *
     * @throws \PHPUnit\Framework\ExpectationFailedException
     */
    public function relationIs(int $id, string $relation)
    {
        Assert::assertArrayHasKey($relation, Arr::get($this->application, 'data.relationships'));

        Assert::assertEquals(
            $id,
            Arr::get($this->application, "data.relationships.{$relation}.data.id")
        );
    }
}
