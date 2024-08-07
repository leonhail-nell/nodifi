<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Income\MemberContributions;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Income\OtherIncome;

class Income extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Income\IndividualMemberContributions[]|null */
    public ?array $individualMemberContributions;

    public ?MemberContributions $memberContributions;

    public ?OtherIncome $otherIncome;

    /** @var float|int|null */
    public $totalIncome;
}
