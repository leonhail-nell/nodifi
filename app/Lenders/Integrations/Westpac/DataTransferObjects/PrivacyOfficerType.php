<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PrivacyOfficerType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $privacyOfficerName;

    public ?string $phone;

    public ?string $email;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
