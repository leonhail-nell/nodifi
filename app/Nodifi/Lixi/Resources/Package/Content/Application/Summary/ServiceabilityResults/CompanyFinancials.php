<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\LixiDataTransferObject;

class CompanyFinancials extends LixiDataTransferObject
{
    public ?string $x_CompanyFinancials;

    public function references(): array
    {
        return [
            'x_CompanyFinancials',
        ];
    }
}
