<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;

final class MessageType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $printing;

    public ?Enum\YesNo $showLetterToSupplier;

    public ?string $content;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
