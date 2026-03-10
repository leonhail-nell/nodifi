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
        $lenders = $request->authenticatedUser()->defaultGroup?->lenders()->orderBy('name')->get() ?? collect();

        return LenderData::collect(
            $lenders->pushWhen($request->boolean('includeOther'), Lender::firstWhere('slug', LenderSlug::Other)),
            DataCollection::class
        );
    }
}
