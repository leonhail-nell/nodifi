<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class FastTrackPolicyType extends DataTransferObject
{
    public ?string $fastTrackReason;
}
