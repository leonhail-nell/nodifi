<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AddGuaranteeSecurity extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?DateTimeImmutable $actionDate;

    public ?string $x_Security;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
        ]));
    }
}
