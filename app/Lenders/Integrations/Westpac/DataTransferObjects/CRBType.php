<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class CRBType extends DataTransferObject
{
    public ?string $phone;

    public ?string $email;
}
