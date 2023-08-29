<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;

final class RepresentationType extends DataTransferObject
{
    public ?YesNo $self;

    public ?string $reference;
}
