<?php

declare(strict_types=1);

namespace App\Nodifi\Support\AddApplicationPart;

use Exception;

class AddApplicationPartException extends Exception
{
    const PARENT_NOT_IN_PART_TREE = 1;

    const NO_ATTACHED_LOAN = 2;

    const ADDING_CYCLIC_DEPENDENCY = 3;

    public static function parentNotInPartTree(): self
    {
        return new static(
            "Cannot add application part as it's parent is not in the application's part tree!",
            static::PARENT_NOT_IN_PART_TREE
        );
    }

    public static function noAttachedLoan(): self
    {
        return new static(
            'Cannot add application part as the application does not have an attached loan!',
            static::NO_ATTACHED_LOAN
        );
    }

    public static function addingCyclicDependency(): self
    {
        return new static(
            'Cannot add application part as the new part would create a cyclic dependency.',
            static::ADDING_CYCLIC_DEPENDENCY
        );
    }
}
