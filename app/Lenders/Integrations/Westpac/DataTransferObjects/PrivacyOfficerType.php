<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PrivacyOfficerType extends DataTransferObject
{
    public ?string $privacyOfficerName;

    public ?string $phone;

    public ?string $email;
}
