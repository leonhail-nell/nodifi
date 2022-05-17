<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\IndependentAdviceTypeRequired;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class IndependentAdvice extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?string $x_Address;

    public ?string $x_Advisor;

    public ?DateTimeImmutable $date;

    public ?IndependentAdviceTypeRequired $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'type' => IndependentAdviceTypeRequired::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
