<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\LenderData;
use App\Models\Application\Lender;

class ApplicationLendersController
{
    public function __invoke(
    ) {
        return LenderData::collection(Lender::all());
    }
}
