<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class MaritalStatusDetails extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonImmutable $maritalStatusChangeDate;

    public ?YesNo $spouseEarnsIncome;

    public ?string $x_Spouse;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'maritalStatusChangeDate' => $this->parseDate(data_get($parameters, 'maritalStatusChangeDate')),
            'spouseEarnsIncome' => YesNo::tryFrom(data_get($parameters, 'spouseEarnsIncome')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Spouse',
        ];
    }
}
