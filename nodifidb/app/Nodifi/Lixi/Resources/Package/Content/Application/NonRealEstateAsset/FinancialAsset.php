<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\FinancialAssetType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\Shares;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;

class FinancialAsset extends LixiDataTransferObject implements AssetDescriptor
{
    public ?FinancialAccount $accountNumber;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?Shares $shares;

    public ?YesNo $transferOwnershipToSMSF;

    public ?FinancialAssetType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'transferOwnershipToSMSF' => YesNo::tryFrom(data_get($parameters, 'transferOwnershipToSMSF')),
            'type' => FinancialAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
