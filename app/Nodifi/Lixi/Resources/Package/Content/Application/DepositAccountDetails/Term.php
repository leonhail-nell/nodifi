<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Enum\DurationUnits;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;

class Term extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Term\DistinctAccountPeriod[]|null */
    public ?array $distinctAccountPeriod;

    public ?Duration $fundingWindow;

    public ?YesNo $ongoingTerm;

    public ?int $totalTermDuration;

    public ?DurationUnits $totalTermUnits;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ongoingTerm' => YesNo::tryFrom(data_get($parameters, 'ongoingTerm')),
            'totalTermUnits' => DurationUnits::tryFrom(data_get($parameters, 'totalTermUnits')),
        ]));
    }
}
