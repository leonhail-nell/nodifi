<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;

use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails\OffsetAccount;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences\FundsAccessTypeDetails\Redraw;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FundsAccessTypeDetails extends FlexibleDataTransferObject
{
    public ?OffsetAccount $offsetAccount;

    public ?Redraw $redraw;
}
