<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class FinancialProvider extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $custodyPercentage;

    public ?string $x_Party;

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
