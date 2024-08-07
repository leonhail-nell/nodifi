<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\CommissionStructure;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Commission extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $commissionAmount;

    public ?YesNo $commissionPaid;

    public ?CommissionStructure $commissionStructure;

    /** @var float|int|null */
    public $GSTAmount;

    /** @var float|int|null */
    public $ITCAmount;

    public ?string $otherCommissionStructureDescription;

    public ?string $promotionCode;

    public ?YesNo $thirdPartyReferee;

    /** @var float|int|null */
    public $trail;

    /** @var float|int|null */
    public $upfrontPayment;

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
