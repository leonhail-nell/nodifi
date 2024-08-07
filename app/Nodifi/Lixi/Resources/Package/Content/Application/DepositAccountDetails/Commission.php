<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Enum\CommissionStructure;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Commission extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $commissionAmount;

    public ?YesNo $commissionPaid;

    public ?CommissionStructure $commissionStructure;

    public ?string $otherCommissionStructureDescription;

    public ?string $promotionCode;

    public ?YesNo $thirdPartyReferee;

    /** @var float|int|null */
    public $trail;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'commissionPaid' => YesNo::tryFrom(data_get($parameters, 'commissionPaid')),
            'commissionStructure' => CommissionStructure::tryFrom(data_get($parameters, 'commissionStructure')),
            'thirdPartyReferee' => YesNo::tryFrom(data_get($parameters, 'thirdPartyReferee')),
        ]));
    }
}
