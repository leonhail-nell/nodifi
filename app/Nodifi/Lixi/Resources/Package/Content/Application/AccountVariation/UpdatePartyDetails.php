<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;

class UpdatePartyDetails extends LixiDataTransferObject
{
    public ?string $x_LoanParty;

    public function references(): array
    {
        return [
            'x_LoanParty',
        ];
    }
}
