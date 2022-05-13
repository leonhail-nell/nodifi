<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany\Contact;
use App\Nodifi\Lixi\Resources\PersonName;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedPerson extends FlexibleDataTransferObject
{
    use ParsesDates;
    use UniquelyIdentified;

    public ?DateTimeImmutable $dateOfBirth;

    public ?Contact $contact;

    public ?PersonName $personName;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfBirth' => $this->parseDate(data_get($parameters, 'dateOfBirth')),
        ]));
}
