<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Data\Set;
use Tests\TestCase;

class SetTest extends TestCase
{
    /** @test */
    public function it_can_construct_a_set()
    {
        $set = new Set('one', 'two', 'three');

        $this->assertSame([
            'one',
            'two',
            'three',
        ], $set->all());

        $this->assertSame('one', $set[0]);
        $this->assertSame('two', $set[1]);
        $this->assertSame('three', $set[2]);
    }

    /** @test */
    public function it_can_construct_a_set_with_an_array()
    {
        $set = new Set(['one', 'two', 'three']);

        $this->assertSame([
            'one',
            'two',
            'three',
        ], $set->all());

        $this->assertSame('one', $set[0]);
        $this->assertSame('two', $set[1]);
        $this->assertSame('three', $set[2]);
    }

    /** @test */
    public function it_can_construct_a_set_with_array_and_single_values()
    {
        $set = new Set('zero', ['one', 'two', 'three'], 'four');

        $this->assertSame([
            'zero',
            'one',
            'two',
            'three',
            'four',
        ], $set->all());

        $this->assertSame('zero', $set[0]);
        $this->assertSame('one', $set[1]);
        $this->assertSame('two', $set[2]);
        $this->assertSame('three', $set[3]);
        $this->assertSame('four', $set[4]);
    }

    /** @test */
    public function it_enforces_unique_values()
    {
        $set = new Set('zero', 'one', ['two', 'three'], 'one', 'four', ['five', 'zero']);

        $this->assertSame([
            'zero',
            'one',
            'two',
            'three',
            'four',
            'five',
        ], $set->all());

        $this->assertSame('zero', $set[0]);
        $this->assertSame('one', $set[1]);
        $this->assertSame('two', $set[2]);
        $this->assertSame('three', $set[3]);
        $this->assertSame('four', $set[4]);
        $this->assertSame('five', $set[5]);
    }

    /** @test */
    public function it_can_construct_an_empty_set()
    {
        $set = new Set();

        $this->assertEmpty($set->all());
    }

    /** @test */
    public function it_can_append_to_a_set()
    {
        $set = new Set();

        $this->assertEmpty($set->all());

        $set->append('one');
        $this->assertSame(['one'], $set->all());

        $set->append(['two', 'three'], 'four');
        $this->assertSame([
            'one',
            'two',
            'three',
            'four',
        ], $set->all());

        $set->append('two');
        $this->assertSame([
            'one',
            'two',
            'three',
            'four',
        ], $set->all());
    }

    /** @test */
    public function it_can_unset_an_item()
    {
        $set = new Set('one', 'two', 'three');

        $this->assertSame([
            'one',
            'two',
            'three',
        ], $set->all());

        unset($set[1]);

        $this->assertSame([
            'one',
            'three',
        ], $set->all());
    }
}
