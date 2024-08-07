<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails\OffsetAccount;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails\Redraw;

class FundsAccessTypeDetails extends LixiDataTransferObject
{
    public ?OffsetAccount $offsetAccount;

    public ?Redraw $redraw;
}
