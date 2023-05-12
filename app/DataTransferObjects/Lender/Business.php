<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Lender;

use App\DataTransferObjects\Lender;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\Fields\Business as PepperBusiness;
use Illuminate\Support\Arr;

class Business extends Lender
{
    public PepperBusiness $pepper;

    public function __construct(?array $parameters = [])
    {
        $lender = json_decode($parameters['lender'] ?: '', associative: true);
        $attributes = Arr::except($parameters ?: [], ['lender']);

        parent::__construct([
            'pepper' => PepperBusiness::fromAttribute($lender['pepper'] ?? [], $attributes),
        ]);
    }
}
