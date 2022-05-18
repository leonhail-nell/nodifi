<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ContributionFundsType;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContributionFunds extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $amount;

    public ?string $description;

    public ?YesNo $loan;

    public ?ContributionFundsType $type;

    public ?string $x_AssociatedLoanAccount;

    public ?string $x_FundsHeldInAccount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'loan' => YesNo::tryFrom(data_get($parameters, 'loan')),
            'type' => ContributionFundsType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
