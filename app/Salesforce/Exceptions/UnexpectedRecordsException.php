<?php

declare(strict_types=1);

namespace App\Salesforce\Exceptions;

use App\Salesforce\Enums\SalesforceObject;
use RuntimeException;

class UnexpectedRecordsException extends RuntimeException
{
    public static function multipleRecordsFound(SalesforceObject $object, int $expected, int $found): self
    {
        return new self("{$found} `{$object->value}` records found. {$expected} expected.");
    }

    public static function noneFound(SalesforceObject $object, int $expected): self
    {
        return new self("No `{$object->value}` records found. {$expected} expected.");
    }

    public static function oneFound(SalesforceObject $object, $expected)
    {
        return new self("1 `{$object->value}` record found. {$expected} expected.");
    }
}
