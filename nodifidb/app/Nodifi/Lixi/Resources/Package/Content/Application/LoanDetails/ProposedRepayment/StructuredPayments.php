<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Enum\Frequency;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class StructuredPayments extends FlexibleDataTransferObject
{
    public ?Frequency $baseFrequency;

    /** @var \App\Nodifi\Lixi\Resources\Payment[] */
    public $payment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'baseFrequency' => Frequency::tryFrom(data_get($parameters, 'baseFrequency')),
        ]));
    }
}
