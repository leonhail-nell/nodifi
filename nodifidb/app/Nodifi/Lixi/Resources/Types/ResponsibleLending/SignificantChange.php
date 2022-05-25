<?php

namespace App\Nodifi\Lixi\Resources\Types\ResponsibleLending;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SignificantChange;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class SignificantChange extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?SignificantChange $change;

    public ?string $description;

    public ?CarbonImmutable $endDate;

    /** @var float|int|null */
    public $monthlyFinancialImpact;

    public ?CarbonImmutable $startDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'change' => SignificantChange::tryFrom(data_get($parameters, 'change')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
        ]));
    }
}
