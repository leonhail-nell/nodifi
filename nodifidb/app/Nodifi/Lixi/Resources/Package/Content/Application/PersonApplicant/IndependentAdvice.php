<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\IndependentAdviceTypeRequired;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class IndependentAdvice extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?CarbonImmutable $date;

    public ?IndependentAdviceTypeRequired $type;

    public ?string $x_Address;

    public ?string $x_Advisor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'date' => $this->parseDate(data_get($parameters, 'date')),
            'type' => IndependentAdviceTypeRequired::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Address',
            'x_Advisor',
        ];
    }
}
