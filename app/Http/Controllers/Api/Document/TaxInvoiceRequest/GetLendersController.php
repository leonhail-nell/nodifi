<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Document\TaxInvoiceRequest;

use App\Data\LenderData;
use App\Enums\LenderSlug;
use App\Models\Application\Lender;

class GetLendersController
{
    public function __invoke()
    {
        return LenderData::collection(Lender::where('slug', '<>', LenderSlug::Other)->get());
    }
}
