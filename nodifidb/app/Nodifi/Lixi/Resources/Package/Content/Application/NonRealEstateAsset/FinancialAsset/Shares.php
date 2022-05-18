<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;

use App\Nodifi\Lixi\Enum\ShareType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Shares extends FlexibleDataTransferObject
{
    public ?string $classOfShare;

    public ?string $holderIdentificationNumber;

    public ?string $issuingCompany;

    public ?int $quantityOfShares;

    public ?ShareType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'type' => ShareType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
