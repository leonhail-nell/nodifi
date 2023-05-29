<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class MessageType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $printing;

    public ?YesNo $showLetterToSupplier;

    public ?string $content;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
