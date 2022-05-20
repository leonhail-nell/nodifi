<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class BeneficialOwner extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_BeneficialOwner;

    public function references(): array
    {
        return [
            'x_BeneficialOwner',
        ];
    }
}
