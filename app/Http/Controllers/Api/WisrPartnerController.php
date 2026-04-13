<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Lenders\Integrations\Wisr\Actions;
use Illuminate\Http\Request;

class WisrPartnerController extends Controller
{
    public function __invoke(
        Request $request,
        Actions\GetPartners $getPartners,
    ) {
        return response()->json($getPartners($request->input('email')));
    }
}
