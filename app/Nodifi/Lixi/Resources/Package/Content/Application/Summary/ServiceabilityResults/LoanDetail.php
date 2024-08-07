<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class LoanDetail extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_LoanDetail;

    public function references(): array
    {
        return [
            'x_LoanDetail',
        ];
    }
}
