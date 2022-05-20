<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Shareholder extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $percentOwned;

    public ?string $x_Shareholder;

    public function references(): array
    {
        return [
            'x_Shareholder',
        ];
    }
}
