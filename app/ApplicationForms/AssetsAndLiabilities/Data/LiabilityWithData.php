<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveInvestmentPropertyRequest;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveOwnerOccupiedPropertyRequest;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\Data\Data;
use App\Models\Application\Liability;
use Illuminate\Support\Collection;

final class LiabilityWithData extends Data
{
    public function __construct(
        public ?Liability $liability = null,
        public ?UpdateLiabilityData $liabilityData = null,
        public ?UpdateExpenseData $expenseData = null,
    ) {}

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\ApplicationForms\AssetsAndLiabilities\Data\LiabilityWithData>
     */
    public static function fromSavePropertyRequest(
        SaveOwnerOccupiedPropertyRequest
        |SaveInvestmentPropertyRequest $request,
    ): Collection {
        return UpdateLiabilityData::fromSavePropertyRequest($request)
            ->zip(UpdateExpenseData::fromSavePropertyRequest($request))
            ->map(fn ($data, $index) => new self(
                liability: Liability::find($request->input("liabilities.{$index}.id")),
                liabilityData: $data[0],
                expenseData: $data[1],
            ));
    }
}
