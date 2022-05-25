<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\CurrentMarketData;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\ProfitAndLoss;
use Carbon\CarbonImmutable;

class CompanyFinancials extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?BalanceSheet $balanceSheet;

    public ?CurrentMarketData $currentMarketData;

    public ?CarbonImmutable $endDate;

    public ?ProfitAndLoss $profitAndLoss;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
        ]));
    }
}
