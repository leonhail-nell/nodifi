<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PopulateApplicationRolesRequest;
use App\Nodifi\FillApplication\FillApplicationStrategy;

class FillApplicationRolesController extends Controller
{
    public function __invoke(PopulateApplicationRolesRequest $request)
    {
        FillApplicationStrategy::fromStrategy(
            FillApplicationStrategy::SIMPLE_KYC,
            $request->input('application-guid'),
            [
                'abn' => $request->input('abn'),
                'acn' => $request->input('acn'),
            ]
        );
    }
}
