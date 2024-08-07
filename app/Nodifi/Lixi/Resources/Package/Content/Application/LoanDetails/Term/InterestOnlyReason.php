<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\InterestOnlyReason as InterestOnlyReasonEnum;
use App\Nodifi\Lixi\LixiDataTransferObject;

class InterestOnlyReason extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $description;

    public ?InterestOnlyReasonEnum $reason;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'reason' => InterestOnlyReasonEnum::tryFrom(data_get($parameters, 'reason')),
        ]));
    }
}
