<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Insurance as BaseInsurance;
use App\Lenders\Integrations\Pepper\Enum\Commercial\InsuranceType;

final class Insurance extends BaseInsurance
{
    public ?InsuranceType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => InsuranceType::tryFrom($parameters['type'] ?? null),
        ]));
    }
}
