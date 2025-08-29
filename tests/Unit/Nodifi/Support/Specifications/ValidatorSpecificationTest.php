<?php

declare(strict_types=1);

namespace Tests\Unit\Nodifi\Support\Specifications;

use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Enums\SpecificationMessageSeverity;
use App\Nodifi\Support\Specifications\ValidatorSpecification;
use Tests\TestCase;

uses(TestCase::class);

function testValidatorSpecification(
    array $data = [],
    array $messages = [],
    array $attributes = [],
) {
    return new class($data, $messages, $attributes) extends ValidatorSpecification
    {
        public function __construct(
            private array $data,
            private array $messages,
            private array $attributes,
        ) {}

        public function rules(): array
        {
            return [
                'test' => [
                    'required',
                    'integer',
                    'max:10',
                    'min:0',
                ],
            ];
        }

        public function data(): array
        {
            return $this->data;
        }

        public function messages(): array
        {
            return $this->messages;
        }

        public function attributes(): array
        {
            return $this->attributes;
        }
    };
}

function testValidatorSpecificationWithTransform()
{
    return new class() extends ValidatorSpecification
    {
        public function __construct() {}

        public function rules(): array
        {
            return [
                'test' => [
                    'required',
                    'integer',
                    'max:10',
                    'min:0',
                ],
            ];
        }

        public function data(): array
        {
            return ['test' => 'invalid'];
        }

        public function transform(SpecificationMessage $message, string $field, string $errorName, string $errorMessage): SpecificationMessage
        {
            return $message->info();
        }
    };
}

it('returns messages based on validation rules', function () {
    $specification = testValidatorSpecification(['test' => 'invalid']);

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(1)
        ->{0}->name->toBe('test')
        ->{0}->message->toBe('The test field must be an integer.')
        ->{0}->entity->toBeNull()
        ->{0}->isMissing->toBeFalse();
});

it('defaults to a severity level of "warning"', function () {
    $specification = testValidatorSpecification(['test' => 'invalid']);

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Warning);
});

it('marks a required field error as "missing"', function () {
    $specification = testValidatorSpecification(['test' => '']);

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(1)
        ->{0}->isMissing->toBeTrue();
});

it('support custom messages', function () {
    $specification = testValidatorSpecification(
        ['test' => 'invalid'],
        ['test' => ['integer' => 'My custom message.']],
    );

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(1)
        ->{0}->message->toBe('My custom message.');
});

it('support custom attribute names', function () {
    $specification = testValidatorSpecification(
        ['test' => 'invalid'],
        ['test' => ['integer' => 'My custom message for ":attribute".']],
        ['test' => 'My Custom Name'],
    );

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(1)
        ->{0}->name->toBe('My Custom Name')
        ->{0}->message->toBe('My custom message for "My Custom Name".');
});

it('transforms the message', function () {
    $specification = testValidatorSpecificationWithTransform();

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});
