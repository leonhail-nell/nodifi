<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use Carbon\CarbonInterface;

final class SupportingDocumentType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $filePath;

    public ?string $fileName;

    public ?string $fileDescription;

    public ?CarbonInterface $dateAttached;

    public ?CarbonInterface $dateSubmitted;

    public ?CarbonInterface $dateSettled;

    public ?string $fileSize;

    public ?YesNo $documentSettled;

    public ?YesNo $selected;

    public ?string $attachmentType;

    public ?YesNo $filePresent;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
