<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Exceptions;

use Exception;

class MoneyPlaceException extends Exception
{
    public function __construct(protected array $errorData, $code = 400)
    {
        parent::__construct(json_encode($errorData) ?: 'Money Place submission was unsuccessful', $code);
    }

    public function getErrorData(): array
    {
        return $this->errorData;
    }
}
