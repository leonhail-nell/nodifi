<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Income;

use App\Nodifi\Lixi\LixiDataTransferObject;

class MemberContributions extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $mandatoryContributions;

    /** @var float|int|null */
    public $totalContributions;

    /** @var float|int|null */
    public $voluntaryConcessional;

    /** @var float|int|null */
    public $voluntaryNonConcessional;
}
