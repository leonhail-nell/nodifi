<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;

class LoanDetails extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_LoanDetails;

    public function references(): array
    {
        return [
            'x_LoanDetails',
        ];
    }
}
