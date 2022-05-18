<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\FeaturesSelected;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\AccountHolding;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OffsetAccount extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?FinancialAccount $accountNumber;

    public ?AccountHolding $holding;

    public ?YesNo $isExisting;

    public ?string $x_Account;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'holding' => AccountHolding::tryFrom(data_get($parameters, 'holding')),
            'isExisting' => YesNo::tryFrom(data_get($parameters, 'isExisting')),
        ]));
    }
}
