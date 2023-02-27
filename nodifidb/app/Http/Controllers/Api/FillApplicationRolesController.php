<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FillApplicationRolesRequest;
use App\Nodifi\FillApplication\FillApplicationStrategy;

class FillApplicationRolesController extends Controller
{
    public function __invoke(FillApplicationRolesRequest $request)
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
