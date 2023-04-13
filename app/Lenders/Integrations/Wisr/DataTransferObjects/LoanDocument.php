<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use Spatie\DataTransferObject\DataTransferObject;

final class LoanDocument extends DataTransferObject
{
    public ?string $documentType;

    public bool $hasFileUploaded;

    public ?string $verification;
}
