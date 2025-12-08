<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use RuntimeException;

class PartTreeException extends RuntimeException
{
    const CYCLIC_DEPENDENCY = 1;

    const PART_NOT_IN_TREE = 2;

    const APPLICATION_REQUIRES_LOAN = 3;

    const TRAVERSAL_BETWEEN_UNRELATED_TREES = 4;

    const DEPTH_IS_REQUIRED = 5;

    public static function cyclicDependency(Part $part, Person|Business|Organisation|Individual|Reference|null $entity): self
    {
        return new self(vsprintf('Cyclic dependency encountered in the Part Tree for part `%s` and node%s.', [
            $part->id,
            $entity ? " `{$entity->id}`" : null,
        ]), static::CYCLIC_DEPENDENCY);
    }

    public static function partNotInTree(Part $part): self
    {
        return new self(
            "Part `{$part->id}` is not in the Part Tree.",
            static::PART_NOT_IN_TREE,
        );
    }

    public static function applicationRequiresLoan(Application $application): self
    {
        return new self(
            "Application `{$application->id}` must have a loan.",
            static::APPLICATION_REQUIRES_LOAN,
        );
    }

    public static function traversalBetweenUnrelatedTrees(Part $part): self
    {
        return new self(
            "Part `{$part->id}` represents a traversal to a different part tree and cannot be followed.",
            static::TRAVERSAL_BETWEEN_UNRELATED_TREES,
        );
    }

    public static function depthIsRequired(): self
    {
        return new self(
            'A traversal depth must be specified when cyclic detection is disabled.',
            static::DEPTH_IS_REQUIRED,
        );
    }

    public function isCyclicDependency(): bool
    {
        return $this->getCode() === PartTreeException::CYCLIC_DEPENDENCY;
    }
}
