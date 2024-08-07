<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types\ResponsibleLending;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SignificantChange as SignificantChangeEnum;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Carbon\CarbonInterface;

class SignificantChange extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?SignificantChangeEnum $change;

    public ?string $description;

    public ?CarbonInterface $endDate;

    /** @var float|int|null */
    public $monthlyFinancialImpact;

    public ?CarbonInterface $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'change' => SignificantChangeEnum::tryFrom(data_get($parameters, 'change')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
        ]));
    }
}
