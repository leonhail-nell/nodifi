<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class IPFFinancedPoliciesType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\IPFFinancedPolicyType[]|null */
    public ?array $IPFFinancedPolicy;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
