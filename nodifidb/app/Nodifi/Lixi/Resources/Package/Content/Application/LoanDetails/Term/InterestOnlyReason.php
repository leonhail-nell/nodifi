<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InterestOnlyReason;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestOnlyReason extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?InterestOnlyReason $reason;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'reason' => InterestOnlyReason::tryFrom(data_get($parameters, 'reason')),
        ]));
    }
}
