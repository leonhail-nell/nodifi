<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MaritalStatusDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Spouse;

    public ?DateTimeImmutable $maritalStatusChangeDate;

    public ?YesNo $spouseEarnsIncome;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'maritalStatusChangeDate' => $this->parseDate(data_get($parameters, 'maritalStatusChangeDate')),
            'spouseEarnsIncome' => YesNo::tryFrom(data_get($parameters, 'spouseEarnsIncome')),
        ]));
    }
}
