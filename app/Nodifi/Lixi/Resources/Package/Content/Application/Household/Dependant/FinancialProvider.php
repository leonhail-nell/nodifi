<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class FinancialProvider extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
