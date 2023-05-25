<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class WarningMessagesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\MessageType[]|null */
    public ?array $message;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
