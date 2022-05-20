<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InterestOnlyReason;

class InterestOnlyReason extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?InterestOnlyReason $reason;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'reason' => InterestOnlyReason::tryFrom(data_get($parameters, 'reason')),
        ]));
    }
}
