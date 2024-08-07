<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AuthorisedSignatory extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $positionTitle;

    public ?string $x_Signatory;

    public function references(): array
    {
        return [
            'x_Signatory',
        ];
    }
}
