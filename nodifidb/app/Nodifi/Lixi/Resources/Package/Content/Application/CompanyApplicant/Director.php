<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Director extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;

    public ?DateTimeImmutable $appointmentDate;

    public ?string $x_Director;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'appointmentDate' => $this->parseDate(data_get($parameters, 'appointmentDate')),
        ]));
    }
}
