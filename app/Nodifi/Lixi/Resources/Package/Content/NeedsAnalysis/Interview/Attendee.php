<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Interview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Attendee extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
