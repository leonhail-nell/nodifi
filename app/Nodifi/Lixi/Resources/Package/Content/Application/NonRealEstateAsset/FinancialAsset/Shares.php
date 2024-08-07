<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;

use App\Nodifi\Lixi\Enum\ShareType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Shares extends LixiDataTransferObject
{
    public ?string $classOfShare;

    public ?string $holderIdentificationNumber;

    public ?string $issuingCompany;

    public ?int $quantityOfShares;

    public ?ShareType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => ShareType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
