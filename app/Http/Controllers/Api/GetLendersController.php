<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\LenderData;
use App\Enums\LenderSlug;
use App\Models\Application\Lender;
use Illuminate\Http\Request;
use Spatie\LaravelData\DataCollection;

final readonly class GetLendersController
{
    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\LenderData>
     */
    public function __invoke(
        Request $request,
    ): DataCollection {
        return LenderData::collection($request->authenticatedUser()->defaultGroup?->lenders()->orderBy('name')->get()
            ->pushWhen($request->boolean('includeOther'), Lender::firstWhere('slug', LenderSlug::Other))
        );
    }
}
