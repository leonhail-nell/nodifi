<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Beneficiary extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $percentage;

    public ?string $x_Beneficiary;

    public function references(): array
    {
        return [
            'x_Beneficiary',
        ];
    }
}
