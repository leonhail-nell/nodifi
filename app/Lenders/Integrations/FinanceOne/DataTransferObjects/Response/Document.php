<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Document extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public string $documentId;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'documentId' => $parameters['data']['uuid'],
        ]));
    }

    public function toArray(): array
    {
        return [
            'documentId' => $this->documentId,
        ];
    }
}
