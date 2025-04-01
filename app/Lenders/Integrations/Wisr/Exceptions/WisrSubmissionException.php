<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Exceptions;

use RuntimeException;

class WisrSubmissionException extends RuntimeException
{
    public function __construct(protected array $errorData, $code = 400)
    {
        parent::__construct(json_encode($errorData) ?: 'Wisr submission was unsuccessful', $code);
    }

    public function getErrorData(): array
    {
        return $this->errorData;
    }
}
