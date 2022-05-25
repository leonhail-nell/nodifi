<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class Director extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?CarbonImmutable $appointmentDate;

    public ?string $x_Director;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'appointmentDate' => $this->parseDate(data_get($parameters, 'appointmentDate')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Director',
        ];
    }
}
