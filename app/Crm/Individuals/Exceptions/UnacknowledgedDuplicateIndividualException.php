<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Exceptions;

use RuntimeException;

final class UnacknowledgedDuplicateIndividualException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Duplicates exist for the provided details and has not been acknowledged.');
    }
}
