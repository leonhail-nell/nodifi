<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Term;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InterestType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\Duration;

class DistinctAccountPeriod extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?Duration $duration;

    public ?InterestType $interestType;

    public ?string $x_RateComposition;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'interestType' => InterestType::tryFrom(data_get($parameters, 'interestType')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_RateComposition',
        ];
    }
}
