<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Enum\LicenceAssetType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;

class Licence extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;

    public ?string $licenceNumber;

    public ?LicenceAssetType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => LicenceAssetType::tryFrom(data_get($parameters, 'type')),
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
                'Licence',
                $this->licenceNumber,
                $this->type?->value,
            ])->filter()->implode(' - '),
        ];
    }
}
