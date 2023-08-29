<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class TrusteeType extends DataTransferObject
{
    public ?ReferencesType $references;
}
