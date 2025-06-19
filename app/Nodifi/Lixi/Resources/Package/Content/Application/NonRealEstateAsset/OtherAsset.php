<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Enum\OtherAssetType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;

class OtherAsset extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;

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

    public function purchaseKind(): Purchase
    {
        return Purchase::otherNotListed();
    }

    public function toSecurity(): array
    {
        return [
            'kind_id' => $this->purchaseKind()->value,
            'description' => collect([
                $this->description,
                $this->type?->value,
            ])->filter()->implode(' - '),
        ];
    }
}
