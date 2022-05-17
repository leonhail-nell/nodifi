<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Enum\CommissionStructure;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Commission extends FlexibleDataTransferObject
{
    public ?CommissionStructure $commissionStructure;

    public ?YesNo $commissionPaid;

    public ?YesNo $thirdPartyReferee;

    public ?float $commissionAmount;

    public ?float $trail;

    public ?string $otherCommissionStructureDescription;

    public ?string $promotionCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'commissionPaid' => YesNo::tryFrom(data_get($parameters, 'commissionPaid')),
            'commissionStructure' => CommissionStructure::tryFrom(data_get($parameters, 'commissionStructure')),
            'thirdPartyReferee' => YesNo::tryFrom(data_get($parameters, 'thirdPartyReferee')),
        ]));
    }
}
