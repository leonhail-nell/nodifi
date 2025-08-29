<?php

declare(strict_types=1);

namespace Tests\Unit\Nodifi\Support\Specifications;

use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Specification;
use Tests\TestCase;

uses(TestCase::class);

function testSpecification()
{
    return new class() extends Specification
    {
        public function run(): array
        {
            return [
                SpecificationMessage::fromSpecification($this)->name('Message One'),
                SpecificationMessage::fromSpecification($this)->name('Message Two'),
                SpecificationMessage::fromSpecification($this)->name('Message Three'),
            ];
        }
    };
}

it('runs a specification', function () {
    $specification = testSpecification();

    expect($specification->run())
        ->toContainOnlyInstancesOf(SpecificationMessage::class)
        ->toHaveCount(3)
        ->{0}->name->toBe('Message One')
        ->{1}->name->toBe('Message Two')
        ->{2}->name->toBe('Message Three');
});
