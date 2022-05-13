<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

class Watercraft extends Asset
{
    public ?string $hullIdentificationNumber;

    public ?string $watercraftOfficialNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft\OutboardMotor[]|null */
    public ?array $outboardMotor;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => WatercraftType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
