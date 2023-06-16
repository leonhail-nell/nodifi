<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class UploadDocument extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public ?string $id;

    public ?string $loanId;

    public ?string $file;

    public ?string $documentType;

    public ?string $note;

    public ?int $byteSize;

    public ?string $createdAt;
}
