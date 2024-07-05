<?php

declare(strict_types=1);
use Illuminate\Support\Arr;
use Tests\TestCase;

uses(TestCase::class);

describe('Arr Macros', function () {
    it('can recursively remove a key from an array', function () {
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

        expect(Arr::forgetRecursive($input, 'remove'))->toMatchArray([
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
        ]);
    });

    it('can recursively make the keys formatted in snake case', function () {
        $input = [
            [
                'camelCase' => 'this',
                'snake_case' => 'this',
                'TitleCase' => 'this',
                'space case' => 'this',
                'array' => [
                    'camelCase' => 'here',
                    'TitleCase' => 'this',
                    'and' => [
                        'space case' => 'in here',
                        'TitleCase' => 'this',
                        'but' => [
                            'camelCase' => 'there is more',
                            'space case' => 'this',
                        ],
                    ],
                ],
            ],
            [
                'camelCase' => 'this',
                'snake_case' => 'this',
                'array' => [
                    'camelCase' => 'here',
                    'TitleCase' => 'this',
                ],
            ],
        ];

        expect(Arr::snakeCaseKey($input))->toMatchArray([
            [
                'camel_case' => 'this',
                'snake_case' => 'this',
                'title_case' => 'this',
                'space_case' => 'this',
                'array' => [
                    'camel_case' => 'here',
                    'title_case' => 'this',
                    'and' => [
                        'space_case' => 'in here',
                        'title_case' => 'this',
                        'but' => [
                            'camel_case' => 'there is more',
                            'space_case' => 'this',
                        ],
                    ],
                ],
            ],
            [
                'camel_case' => 'this',
                'snake_case' => 'this',
                'array' => [
                    'camel_case' => 'here',
                    'title_case' => 'this',
                ],
            ],
        ]);
    });
});
