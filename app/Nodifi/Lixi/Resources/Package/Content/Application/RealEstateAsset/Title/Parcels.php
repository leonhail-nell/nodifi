<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title;

use App\Nodifi\Lixi\Enum\PlanType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Parcels extends LixiDataTransferObject
{
    public ?string $block;

    public ?string $description;

    public ?string $lot;

    public ?string $plan;

    public ?PlanType $planType;

    public ?string $portion;

    public ?string $section;

    public ?string $unit;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title\Parcels\UnitDetails[]|null */
    public ?array $unitDetails;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'planType' => PlanType::tryFrom(data_get($parameters, 'planType')),
        ]));
    }
}
