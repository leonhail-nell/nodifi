<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\NameTitle;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanWriter extends FlexibleDataTransferObject
{
    use ParsesDates;
    use UniquelyIdentified;

    public ?DateTimeImmutable $dateOfBirth;

    public ?string $firstName;

    public ?NameTitle $nameTitle;

    public ?string $surname;

    public ?Contact $contact;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
