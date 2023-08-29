<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class PrincipalsType extends DataTransferObject
{
    /** @var string[]|null */
    public ?array $principal;
}
