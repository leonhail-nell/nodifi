<?php

declare(strict_types=1);

namespace Tests\Unit\Nodifi\Support\Specifications\Concerns;

use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Specification;
use Tests\TestCase;

uses(TestCase::class);

function testSpecification(array $messages)
{
    return new class($messages) extends Specification
    {
        public function __construct(private array $messages) {}

        public function run(): array
        {
            return $this->messages;
        }
    };
}

it('passes if there are no messages with a failure-level severity', function () {
    $specification = testSpecification([
        (new SpecificationMessage('', '', ''))->info(),
        (new SpecificationMessage('', '', ''))->info(),
    ]);

    expect($specification->passes())->toBeTrue();
});

it('fails if there are messages with a failure-level severity', function () {
    $specification = testSpecification([
        (new SpecificationMessage('', '', ''))->warning(),
        (new SpecificationMessage('', '', ''))->info(),
    ]);

    expect($specification->passes())->toBeFalse();
});
