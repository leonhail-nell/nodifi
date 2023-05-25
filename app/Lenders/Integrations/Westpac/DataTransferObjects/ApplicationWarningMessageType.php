<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ApplicationWarningMessageType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\WarningsType[]|null */
    public ?array $warnings;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
