<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\ReleaseSecurityReason;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class ReleaseGuaranteeSecurity extends LixiDataTransferObject
{
    use ParsesDates;

    public ?CarbonImmutable $actionDate;

    public ?ReleaseSecurityReason $reason;

    public ?string $x_Security;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'actionDate' => $this->parseDate(data_get($parameters, 'actionDate')),
            'reason' => ReleaseSecurityReason::tryFrom(data_get($parameters, 'reason')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Security',
        ];
    }
}
