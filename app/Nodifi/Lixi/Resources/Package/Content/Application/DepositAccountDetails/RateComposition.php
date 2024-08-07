<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\RateComposition\BaseRate;

class RateComposition extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?BaseRate $baseRate;

    /** @var float|int|null */
    public $introductoryMargin;

    /** @var float|int|null */
    public $paymentTypeMargin;

    /** @var float|int|null */
    public $productMargin;

    /** @var float|int|null */
    public $termPremium;

    /** @var float|int|null */
    public $totalInterestRate;
}
