<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class ReferencesType extends DataTransferObject
{
    /** @var string[]|null */
    public ?array $reference;
}
