<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Middleware;

use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class InvestmentPropertyAsset
{
    public function __invoke(Request $request, $next)
    {
        throw_unless(
            ! $request->route('asset') instanceof Asset
            || Kinds\Asset::tryFromNull($request->route('asset')->kind_id)?->isInvestmentProperty(),
            NotFoundHttpException::class
        );

        return $next($request);
    }
}
