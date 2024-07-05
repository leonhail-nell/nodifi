<?php

declare(strict_types=1);

use Illuminate\Foundation\Http\FormRequest;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->validationRules = [
        'camelCase' => 'sometimes',
        'snake_case' => 'sometimes',
        'TitleCase' => 'sometimes',
        'space case' => 'sometimes',
        'array' => 'sometimes|array',
    ];
});

it('can turn different form request keys into snake case', function () {
    $formRequest = FormRequest::create('/', 'POST', [
        'camelCase' => 'value',
        'snake_case' => 'value',
        'TitleCase' => 'value',
        'space case' => 'value',
    ]);

    $formRequest->setValidator(validator(
        $formRequest->all(),
        $this->validationRules,
    ));

    expect($formRequest->safeSnake())
        ->ray()
        ->toBe([
            'camel_case' => 'value',
            'snake_case' => 'value',
            'title_case' => 'value',
            'space_case' => 'value',
        ]);
});

it('will snake case the keys in the value if it is an array', function () {
    $formRequest = FormRequest::create('/', 'POST', [
        'array' => [
            'smallInteger' => 1,
            'bigBoolean' => true,
            'date' => date('Y-m-d H:i:s'),
            'string space' => 'string',
            'TitleCase' => 'value',
        ],
    ]);

    $formRequest->setValidator(validator(
        $formRequest->all(),
        $this->validationRules,
    ));

    expect($formRequest->safeSnake())
        ->ray()
        ->toBe(
            [
                'array' => [
                    'small_integer' => 1,
                    'big_boolean' => true,
                    'date' => date('Y-m-d H:i:s'),
                    'string_space' => 'string',
                    'title_case' => 'value',
                ],
            ]
        );
});
