<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Resources\Package\Publisher\Software;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Publisher extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $companyName;

    public ?string $contactName;

    public ?string $email;

    public ?string $LIXICode;

    public ?DateTimeImmutable $publishedDateTime;

    public ?Software $relatedSoftware;

    public ?Software $software;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'publishedDateTime' =>  $this->parseDate(data_get($parameters, 'publishedDateTime')),
        ]));
    }
}
