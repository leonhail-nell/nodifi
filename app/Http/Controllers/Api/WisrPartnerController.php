<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Lenders\Integrations\Wisr\Requests\GetPartners;
use Illuminate\Http\Request;

class WisrPartnerController extends Controller
{
    public function __invoke(Request $request)
    {
        return response()->json(
            collect(config('services.wisr.partner-company-ids'))
                ->map(fn (string $partnerCompanyId) => (new GetPartners(
                    partnerCompanyId: $partnerCompanyId,
                    email: $request->get('email')
                ))->send()->dto())
                ->flatten(1)
                ->filter()
                ->values()
        );
    }
}
