<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Data\Applications\AssetData;
use App\Data\Applications\BusinessData;
use App\Data\Applications\ExpenseData;
use App\Data\Applications\IncomeData;
use App\Data\Applications\LiabilityData;
use App\Data\Applications\OccupancyData;
use App\Data\Applications\PersonData;
use App\Data\Applications\RoleData;
use App\Data\Applications\TotalExpensesData;
use App\Enums\Applications\RoleType;
use App\Http\Requests\Pages\Applications\RolesPageRequest;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

class GetSelectedRole
{
    public function __invoke(RolesPageRequest $request, Application $application): ?Collection
    {

        if ($request->missing('selected.type') || $request->missing('selected.id')) {
            return null;
        }

        return match (RoleType::from($request->input('selected.type'))) {
            RoleType::Person => static::fromPersonData($application, $request->integer('selected.id')),
            RoleType::Business => static::fromBusinessData($application, $request->integer('selected.id')),
            default => null,
        };
    }

    private function fromPersonData(Application $application, int $id): ?Collection
    {
        $person = $application->people->find($id);

        if (! $person) {
            return null;
        }

        return collect(PersonData::from($person))
            ->put('incomes', IncomeData::collection($person->incomes))
            ->put('occupancies', OccupancyData::collection($person->occupancies))
            ->put('details', RoleData::from($person->parentParts()?->first()))
            ->put('assets', $person->assets->map(fn ($asset) => collect(AssetData::from($asset))
                ->put('people', persondata::collection($asset->people))
                ->put('liabilities', LiabilityData::collection($asset->liabilities))
                ->put('expenses', ExpenseData::collection($asset->expenses))
            ))
            ->put('liabilities', $person->liabilities->map(fn ($liability) => collect(LiabilityData::from($liability))
                ->put('people', PersonData::collection($liability->people))
                ->put('expenses', ExpenseData::collection($liability->expenses))
            ))
            ->put('expenses', $person->expenses->map(fn ($expense) => collect(ExpenseData::from($expense))
                ->put('people', PersonData::collection($expense->people))
            ))
            ->put('totalExpenses', TotalExpensesData::from($person->expenses));

    }

    private function fromBusinessData(Application $application, int $id): ?Collection
    {
        $business = $application->businesses->find($id);

        if (! $business) {
            return null;
        }

        return collect(BusinessData::from($business))
            ->put('incomes', IncomeData::collection($business->incomes))
            ->put('details', RoleData::from($business->parentParts()?->first()))
            ->put('assets', $business->assets->map(fn ($asset) => collect(AssetData::from($asset))
                ->put('people', PersonData::collection($asset->people))
                ->put('liabilities', LiabilityData::collection($asset->liabilities))
                ->put('expenses', ExpenseData::collection($asset->expenses))
            ))
            ->put('liabilities', $business->liabilities->map(fn ($liability) => collect(LiabilityData::from($liability))
                ->put('people', PersonData::collection($liability->people))
                ->put('expenses', ExpenseData::collection($liability->expenses))
            ))
            ->put('expenses', $business->expenses->map(fn ($expense) => collect(ExpenseData::from($expense))
                ->put('people', PersonData::collection($expense->people))
            ));
    }
}
