<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kyc\SimpleKyc\DocumentType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Report extends FlexibleDataTransferObject
{
    use Makeable;

    public string $name;

    public string $hash;

    public ?DocumentType $documentType;

    public string $url;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'documentType' => DocumentType::tryFrom($parameters['documentType']),
        ]));
    }

    public function isMainReport(): bool
    {
        return $this->documentType === DocumentType::MainReport;
    }
}
