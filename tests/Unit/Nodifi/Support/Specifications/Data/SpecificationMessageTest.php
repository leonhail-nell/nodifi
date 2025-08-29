<?php

declare(strict_types=1);

namespace Tests\Unit\Nodifi\Support\Specifications\Data;

use App\Models\Application\Income;
use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Enums\SpecificationMessageSeverity;
use App\Nodifi\Support\Specifications\Specification;
use Tests\TestCase;

uses(TestCase::class);

function testSpecification(): Contracts\Specification
{
    return new class() extends Specification
    {
        public function run(): array
        {
            return [];
        }
    };
}
it('create a message from a specification', function () {
    expect(SpecificationMessage::fromSpecification(testSpecification()))
        ->toBeInstanceOf(SpecificationMessage::class)
        ->specification->not->toBeNull();
});

it('gives a message a name', function () {
    $message = SpecificationMessage::fromSpecification(testSpecification())
        ->name('name', 'message');

    expect($message)
        ->name->toBe('name')
        ->message->toBe('message');
});

it('can represent a missing field', function () {
    $defaultMissing = SpecificationMessage::fromSpecification(testSpecification());

    $missing = SpecificationMessage::fromSpecification(testSpecification())
        ->missing();

    $notMissing = SpecificationMessage::fromSpecification(testSpecification())
        ->missingUnless(true);

    $explicitlyMissing = SpecificationMessage::fromSpecification(testSpecification())
        ->missingIf(true);

    expect($defaultMissing)->isMissing->toBeFalse();
    expect($missing)->isMissing->toBeTrue();
    expect($notMissing)->isMissing->toBeFalse();
    expect($explicitlyMissing)->isMissing->toBeTrue();
});

it('can represent an informative message', function () {
    $info = SpecificationMessage::fromSpecification(testSpecification())->info();

    $notInfo = SpecificationMessage::fromSpecification(testSpecification())->infoIf(false);

    $explicitlyInfo = SpecificationMessage::fromSpecification(testSpecification())->infoUnless(false);

    expect($info->severity)->toBe(SpecificationMessageSeverity::Info);
    expect($notInfo->severity)->toBe(SpecificationMessageSeverity::Warning);
    expect($explicitlyInfo->severity)->toBe(SpecificationMessageSeverity::Info);
});

it('can represent a warning (i.e. an error)', function () {
    $defaultWarning = SpecificationMessage::fromSpecification(testSpecification());

    $warning = SpecificationMessage::fromSpecification(testSpecification())
        ->info()
        ->warning();

    $notWarning = SpecificationMessage::fromSpecification(testSpecification())
        ->info()
        ->warningIf(false);

    $explicitlyWarning = SpecificationMessage::fromSpecification(testSpecification())
        ->info()
        ->warningUnless(false);

    expect($defaultWarning->severity)->toBe(SpecificationMessageSeverity::Warning);
    expect($warning->severity)->toBe(SpecificationMessageSeverity::Warning);
    expect($notWarning->severity)->toBe(SpecificationMessageSeverity::Info);
    expect($explicitlyWarning->severity)->toBe(SpecificationMessageSeverity::Warning);
});

it('can represent an identifiable entity', function () {
    $model = SpecificationMessage::fromSpecification(testSpecification())->model(Income::factory()->make([
        'id' => '123',
    ]));

    $entity = SpecificationMessage::fromSpecification(testSpecification())->entity('foo', 'bar');

    expect($model)
        ->entity->id->toBe('123')
        ->entity->type->toBe(Income::class);

    expect($entity)
        ->entity->id->toBe('bar')
        ->entity->type->toBe('foo');
});

it('can check if it represents a failure', function () {
    $passes = SpecificationMessage::fromSpecification(testSpecification())->info();

    $fails = SpecificationMessage::fromSpecification(testSpecification())->warning();

    expect($passes)
        ->isNotFailure()->toBeTrue()
        ->isFailure()->toBeFalse();

    expect($fails)
        ->isNotFailure()->toBeFalse()
        ->isFailure()->toBeTrue();
});
