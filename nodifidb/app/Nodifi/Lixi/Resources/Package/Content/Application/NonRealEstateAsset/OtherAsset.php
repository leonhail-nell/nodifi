<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\OtherAssetType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;

class OtherAsset extends LixiDataTransferObject implements AssetDescriptor
{
    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OtherAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?OtherAssetType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => OtherAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'asset_description' => $this->description ?: null,
        ];
    }
}
