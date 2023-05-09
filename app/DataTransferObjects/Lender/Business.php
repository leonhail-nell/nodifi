<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields\Business as PepperBusiness;

class Business extends Lender
{
    public PepperBusiness $pepper;

    protected function __construct(array $parameters = [])
    {
        parent::__construct([
            'pepper' => PepperBusiness::fromArray($parameters['pepper'] ?? []),
        ]);
    }
}
