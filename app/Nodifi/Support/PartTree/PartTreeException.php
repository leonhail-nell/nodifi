<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use RuntimeException;

class PartTreeException extends RuntimeException
{
    const CYCLIC_DEPENDENCY = 1;

    const PART_NOT_IN_TREE = 2;

    public static function cyclicDependency(Part $part, Person|Business|Reference|null $entity)
    {
        return new static(vsprintf('Cyclic dependency encountered in the Part Tree for part %s and node%s', [
            $part->id,
            $entity ? " {$entity->id}" : null,
        ]), static::CYCLIC_DEPENDENCY);
    }

    public static function partNotInTree(Part $part)
    {
        return new static(
            "Part {$part->id} is not in the Part Tree.",
            static::PART_NOT_IN_TREE,
        );
    }

    public function isCyclicDependency(): bool
    {
        return $this->getCode() === PartTreeException::CYCLIC_DEPENDENCY;
    }
}
