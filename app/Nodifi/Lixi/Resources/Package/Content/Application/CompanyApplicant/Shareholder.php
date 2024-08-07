<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
