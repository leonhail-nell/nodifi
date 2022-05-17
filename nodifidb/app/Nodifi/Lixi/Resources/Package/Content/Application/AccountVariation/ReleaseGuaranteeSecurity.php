<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\ReleaseSecurityReason;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReleaseGuaranteeSecurity extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Security;

    public ?DateTimeImmutable $actionDate;

    public ?ReleaseSecurityReason $reason;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
            'reason' => ReleaseSecurityReason::tryFrom(data_get($parameters, 'reason')),
        ]));
    }
}
