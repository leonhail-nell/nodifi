<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender\Contracts;

use Spatie\DataTransferObject\DataTransferObject;

interface BuildsFromAttributes
{
    public static function fromAttribute(array $lender, array $parameters): DataTransferObject;
}
