<?php

declare(strict_types=1);

namespace App\DataImport\Exceptions;

use App\DataImport\Data\DataImportResult;

final class DryRunException extends \RuntimeException
{
    public function __construct(
        public readonly DataImportResult $result,
    ) {
        parent::__construct('Dry run — rolling back transaction.');
    }
}
