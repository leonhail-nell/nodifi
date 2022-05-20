<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\FinancialAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class CompanyFinancials extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_CompanyFinancials;

    public function references(): array
    {
        return [
            'x_CompanyFinancials',
        ];
    }
}
