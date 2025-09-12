<?php

declare(strict_types=1);

namespace Tests\Unit\Nodifi\Support\Specifications\Concerns;

use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Enums\SpecificationMessageSeverity;
use App\Nodifi\Support\Specifications\Specification;
use Tests\TestCase;

uses(TestCase::class);

function passingSpecification(): Contracts\Specification
{
    return new class() extends Specification
    {
        public function run(): array
        {
            return [(new SpecificationMessage('', '', ''))->info()];
        }
    };
}

function failingSpecification(): Contracts\Specification
{
    return new class() extends Specification
    {
        public function run(): array
        {
            return [new SpecificationMessage('', '', '')];
        }
    };
}

function failingWithInfoSpecification(): Contracts\Specification
{
    return new class() extends Specification
    {
        public function run(): array
        {
            return [
                new SpecificationMessage('', '', ''),
                (new SpecificationMessage('', '', ''))->info(),
            ];
        }
    };
}

it('can "and" specifications', function () {
    $specification = passingSpecification()
        ->and(passingSpecification())
        ->and(passingSpecification());

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(3)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{2}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('can "and" failing specifications', function () {
    $specification = passingSpecification()
        ->and(failingSpecification())
        ->and(passingSpecification());

    expect($specification->passes())->toBeFalse();

    expect($specification->run())
        ->toHaveCount(3)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Warning)
        ->{2}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('can "or" specifications', function () {
    $specification = failingSpecification()
        ->or(passingSpecification())
        ->or(failingSpecification());

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('can "or" failing specifications', function () {
    $specification = failingSpecification()
        ->or(failingSpecification())
        ->or(failingSpecification());

    expect($specification->passes())->toBeFalse();

    expect($specification->run())
        ->toHaveCount(3)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Warning)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Warning)
        ->{2}->severity->toBe(SpecificationMessageSeverity::Warning);
});

it('can "and" many specification', function () {
    $specification = passingSpecification()
        ->and([
            passingSpecification(),
            passingSpecification(),
        ]);

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(3)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{2}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('can "or" many specifications', function () {
    $specification = failingSpecification()
        ->or([
            passingSpecification(),
            failingSpecification(),
        ]);

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('returns the messages from all passing specifications in an "or" conjunction and rejects all messages in failing ones', function () {
    $specification = failingWithInfoSpecification()
        ->or([
            passingSpecification(),
            passingSpecification(),
        ]);

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(2)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('can group specifications', function () {
    $specification = passingSpecification()
        ->and(fn ($group) => $group
            ->or(passingSpecification())
            ->or(failingSpecification())
        )
        ->and(fn ($group) => $group
            ->and(passingSpecification())
            ->and(passingSpecification())
        );

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(4)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{2}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{3}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('can conditionally apply specifications', function () {
    $failingIfSpecification = passingSpecification()
        ->if(true, failingSpecification());

    $passingIfSpecification = passingSpecification()
        ->if(false, failingSpecification());

    $failingUnlessSpecification = passingSpecification()
        ->unless(false, failingSpecification());

    $passingUnlessSpecification = passingSpecification()
        ->unless(true, failingSpecification());

    expect($failingIfSpecification)
        ->passes()->toBeFalse()
        ->run()->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->run()->{1}->severity->toBe(SpecificationMessageSeverity::Warning);

    expect($passingIfSpecification)
        ->passes()->toBeTrue()
        ->run()->{0}->severity->toBe(SpecificationMessageSeverity::Info);

    expect($failingUnlessSpecification)
        ->passes()->toBeFalse()
        ->run()->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->run()->{1}->severity->toBe(SpecificationMessageSeverity::Warning);

    expect($passingUnlessSpecification)
        ->passes()->toBeTrue()
        ->run()->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('handles null in "and" method', function () {
    $specification = passingSpecification()
        ->and(null)
        ->and(passingSpecification());

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(2)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info)
        ->{1}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('handles null in "or" method', function () {
    $specification = failingSpecification()
        ->or(null)
        ->or(passingSpecification());

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('handles null as single parameter in "and" method', function () {
    $specification = passingSpecification()
        ->and(null);

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});

it('handles null as single parameter in "or" method', function () {
    $specification = passingSpecification()
        ->or(null);

    expect($specification->passes())->toBeTrue();

    expect($specification->run())
        ->toHaveCount(1)
        ->{0}->severity->toBe(SpecificationMessageSeverity::Info);
});
