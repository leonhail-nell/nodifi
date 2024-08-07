<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Publisher\Software;
use App\Nodifi\Lixi\Resources\Types\Phone;
use Carbon\CarbonInterface;

class Publisher extends LixiDataTransferObject
{
    use ParsesDates;

    public ?string $companyName;

    public ?string $contactName;

    public ?string $email;

    public ?string $LIXICode;

    public ?Phone $phoneNumber;

    public ?CarbonInterface $publishedDateTime;

    /** @var \App\Nodifi\Lixi\Resources\Package\Publisher\RelatedSoftware[]|null */
    public ?array $relatedSoftware;

    public ?Software $software;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'publishedDateTime' => $this->parseDate(data_get($parameters, 'publishedDateTime')),
        ]));
    }
}
