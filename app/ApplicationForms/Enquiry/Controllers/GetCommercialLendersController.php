<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialLenderData;
use App\Enums\LenderFeature;
use App\Http\Controllers\Controller;
use App\Models\Application\Lender;

class GetCommercialLendersController extends Controller
{
    public function __invoke()
    {
        return CommercialLenderData::collection(
            Lender::query()->supports(LenderFeature::CommercialLending)
                ->orderBy('name')
                ->get()
        );
    }
}
