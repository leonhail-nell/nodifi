<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;

use App\Nodifi\Lixi\Enum\ShareType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shares extends FlexibleDataTransferObject
{
    public ?ShareType $type;

    public ?int $quantityOfShares;

    public ?string $classOfShare;

    public ?string $holderIdentificationNumber;

    public ?string $issuingCompany;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ShareType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
