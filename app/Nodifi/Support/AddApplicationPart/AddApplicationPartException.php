<?php

declare(strict_types=1);

namespace App\Nodifi\Support\AddApplicationPart;

use Exception;

class AddApplicationPartException extends Exception
{
    public static function parentNotInPartTree(): self
    {
        return new static('Cannot add application part as it\'s parent is not in the application\'s part tree!', 1);
    }

    public static function noAttachedLoan(): self
    {
        return new static('Cannot add application part as the application does not have an attached loan!', 2);
    }
}
