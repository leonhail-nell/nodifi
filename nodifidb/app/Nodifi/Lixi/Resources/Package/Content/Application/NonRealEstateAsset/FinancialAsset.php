<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\FinancialAssetType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\Shares;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialAsset extends FlexibleDataTransferObject
{
    public ?FinancialAccount $accountNumber;

    public ?FinancialAssetType $type;

    public ?Shares $shares;

    public ?YesNo $transferOwnershipToSMSF;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'transferOwnershipToSMSF' => YesNo::tryFrom(data_get($parameters, 'transferOwnershipToSMSF')),
            'type' => FinancialAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
