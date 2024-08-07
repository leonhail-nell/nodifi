<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\ProductPackage;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
