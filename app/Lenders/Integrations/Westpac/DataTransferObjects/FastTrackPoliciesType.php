<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class FastTrackPoliciesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\FastTrackPolicyType[]|null */
    public ?array $fastTrackPolicy;
}
