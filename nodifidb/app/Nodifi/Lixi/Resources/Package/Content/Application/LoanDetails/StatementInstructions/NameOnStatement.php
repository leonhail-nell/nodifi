<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class NameOnStatement extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Applicant;

    public function references(): array
    {
        return [
            'x_Applicant',
        ];
    }
}
