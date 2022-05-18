<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Resources\Package\Publisher\Software;
use App\Nodifi\Lixi\Resources\Types\Phone;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Publisher extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $LIXICode;

    public ?string $companyName;

    public ?string $contactName;

    public ?string $email;

    public ?Phone $phoneNumber;

    public ?DateTimeImmutable $publishedDateTime;

    /** @var \App\Nodifi\Lixi\Resources\Package\Publisher\RelatedSoftware[]|null */
    public ?array $relatedSoftware;

    public ?Software $software;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'publishedDateTime' => $this->parseDate(data_get($parameters, 'publishedDateTime')),
        ]));
    }
}
