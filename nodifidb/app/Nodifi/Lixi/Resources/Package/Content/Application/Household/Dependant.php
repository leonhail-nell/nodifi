<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Dependant extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?int $age;

    public ?DateTimeImmutable $dateOfBirth;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant\FinancialProvider[]|null */
    public ?array $financialProvider;

    public ?string $name;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
        ]));
    }
}
