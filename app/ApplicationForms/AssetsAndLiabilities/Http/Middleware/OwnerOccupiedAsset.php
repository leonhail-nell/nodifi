<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Middleware;

use App\Models\Application\Asset;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class OwnerOccupiedAsset
{
    public function __invoke(Request $request, $next)
    {
        throw_if(
            $request->route('asset') instanceof Asset && ! $request->route('asset')->isOwnerOccupied(),
            NotFoundHttpException::class
        );

        return $next($request);
    }
}
