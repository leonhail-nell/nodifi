<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class AdditionalSecuritiesType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AdditionalSecurityType[]|null */
    public ?array $additionalSecurity;
}
