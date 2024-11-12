<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Business as KindsBusiness;

class DeletePartsForBusiness
{
    public function __invoke(
        Business $business,
        ?KindsBusiness $kind,
    ) {
        if (filled($kind) && $business->kind_id !== $kind->value) {
            Part::where('parent_partable_id', $business->id)->delete();
        }
    }
}
