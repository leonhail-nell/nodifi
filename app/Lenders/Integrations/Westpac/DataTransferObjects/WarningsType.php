<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class WarningsType extends DataTransferObject
{
    public ?string $page;

    public ?string $field;

    public ?string $description;
}
