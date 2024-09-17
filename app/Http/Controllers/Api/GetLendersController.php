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
        return LenderData::collection(
            Lender::unless($request->boolean('includeOther'),
                fn ($query) => $query->where('slug', '<>', LenderSlug::Other)
            )
                ->orderBy('name')
                ->get()
        );
    }
}
