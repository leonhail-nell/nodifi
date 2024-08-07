<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\LixiDataTransferObject;

class StructuredPayments extends LixiDataTransferObject
{
    public ?FrequencyFull $baseFrequency;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment\StructuredPayments\Payment[]|null */
    public ?array $payment;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'baseFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'baseFrequency')),
        ]));
    }
}
