<?php

declare(strict_types=1);

namespace Tests\Unit\Nodifi\Support\Specifications\Services;

use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Enums\SpecificationMessageSeverity;
use App\Nodifi\Support\Specifications\Services;
use App\Nodifi\Support\Specifications\Specification;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
use Throwable;

uses(TestCase::class);

function passingSpecification(string $name = 'Info'): Contracts\Specification
{
    return new class($name) extends Specification
    {
        public function __construct(private string $name) {}

        public function run(): array
        {
            return [(new SpecificationMessage(self::class, $this->name, 'Info message.'))->info()];
        }
    };
}

function failingSpecification(string $name = 'Error'): Contracts\Specification
{
    return new class($name) extends Specification
    {
        public function __construct(private string $name) {}

        public function run(): array
        {
            return [new SpecificationMessage(self::class, $this->name, 'Error message.')];
        }
    };
}

it('runs a specification and interperets the result', function () {
    $service = app(Services\Specification::class);

    $specification = passingSpecification()
        ->and(passingSpecification())
        ->and(failingSpecification())
        ->and(failingSpecification());

    expect($service->run($specification))
        ->passes()->toBeFalse()
        ->fails()->toBeTrue()
        ->messages()->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->messages()->toHaveCount(4)
        ->messages()->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->messages()->{1}->severity->toBe(SpecificationMessageSeverity::Info)
        ->messages()->{2}->severity->toBe(SpecificationMessageSeverity::Warning)
        ->messages()->{3}->severity->toBe(SpecificationMessageSeverity::Warning)
        ->failures()->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->failures()->toHaveCount(2)
        ->failures()->{0}->severity->toBe(SpecificationMessageSeverity::Warning)
        ->failures()->{1}->severity->toBe(SpecificationMessageSeverity::Warning);
});

it('throws failures as a validation exception', function () {
    $exception = null;

    $service = app(Services\Specification::class);

    $specification = passingSpecification()
        ->and(passingSpecification())
        ->and(failingSpecification('Error 1'))
        ->and(failingSpecification('Error 2'));

    try {
        $service
            ->run($specification)
            ->throwOnFailure();
    } catch (Throwable $ex) {
        $exception = $ex;
    }

    expect($exception)
        ->toBeInstanceOf(ValidationException::class)
        ->errors()->toEqual([
            'Error 1' => [
                'Error message.',
            ],
            'Error 2' => [
                'Error message.',
            ],
        ]);
});

it('can force specifications to pass', function () {
    $service = app(Services\Specification::class);

    $specification = passingSpecification();

    $result = $service
        ->fake()
        ->alwaysFail()
        ->run($specification);

    expect($result)
        ->passes()->toBeFalse()
        ->messages()->toHaveCount(0);
});

it('can force specifications to fail', function () {
    $service = app(Services\Specification::class);

    $specification = failingSpecification();

    $result = $service
        ->fake()
        ->alwaysPass()
        ->run($specification);

    expect($result)
        ->passes()->toBeTrue()
        ->messages()->toHaveCount(0);
});
