<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CommissionBeneficiary;
use App\Nodifi\Lixi\Enum\CommissionStructure;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Commission extends FlexibleDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $commissionAmount;

    /** @var float|int|null */
    public $trail;

    /** @var float|int|null */
    public $upfrontPayment;

    public ?CommissionBeneficiary $beneficiary;

    public ?CommissionStructure $commissionStructure;

    public ?YesNo $commissionPaid;

    public ?YesNo $thirdPartyReferee;

    public ?string $otherCommissionStructureDescription;

    public ?string $promotionCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'beneficiary' => CommissionBeneficiary::tryFrom(data_get($parameters, 'beneficiary')),
            'commissionPaid' => YesNo::tryFrom(data_get($parameters, 'commissionPaid')),
            'commissionStructure' => CommissionStructure::tryFrom(data_get($parameters, 'commissionStructure')),
            'thirdPartyReferee' => YesNo::tryFrom(data_get($parameters, 'thirdPartyReferee')),
        ]));
    }
}
