<?php

namespace Tests\Unit;

use Illuminate\Support\Arr;
use Tests\TestCase;

class ArrayMacroTest extends TestCase
{
    /** @test */
    public function it_recursively_removes_a_key_from_an_array()
    {
        $input = [
            'keep' => 'this',
            'remove' => 'this',
            'look' => [
                'in' => 'here',
                'remove' => 'this',
                'and' => [
                    'also' => 'in here',
                    'remove' => 'this',
                    'but' => [
                        'wait' => 'there is more',
                        'remove' => 'this',
                    ],
                ],
            ],
        ];

        $this->assertEqualsCanonicalizing([
            'keep' => 'this',
            'look' => [
                'in' => 'here',
                'and' => [
                    'also' => 'in here',
                    'but' => [
                        'wait' => 'there is more',
                    ],
                ],
            ],
        ], Arr::forgetRecursive($input, 'remove'));
    }
}
