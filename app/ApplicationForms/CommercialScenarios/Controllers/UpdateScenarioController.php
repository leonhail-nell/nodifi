<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use Illuminate\Validation\ValidationException;

final readonly class UpdateScenarioController
{
    public function __invoke(
        UpdateScenarioRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        if ($request->has('debtServicingScorecards')) {
            [$businessCalculators, $personCalculators] = Calculator::whereKey($request->input('debtServicingScorecards', []))
                ->get()
                ->partition(
                    fn (Calculator $calculator) => $calculator->isForBusiness()
                );

            $commercialScenario->businesses()->sync(
                $businessCalculators?->map->businesses->flatten()->pluck('id')->all() ?: []
            );

            $commercialScenario->people()->sync(
                $personCalculators?->map->people->flatten()->pluck('id')->all() ?: []
            );
        }

        $lenderNames = $commercialScenario->commercialScenarioEntities
            ->flatMap->commercialScenarioFacilities
            ->pluck('proposed_lender')
            ->filter()
            ->unique()
            ->values();

        throw_if(
            ($lenderNames->count() > 1 || $lenderNames->count() === 0) && $commercialScenario->is_primary,
            ValidationException::withMessages(['primary-scenarios' => "Primary scenarios only allow for new funding or refinancing through a single lender. Any additional funds or updated facilities must also come from this sole lender if their proposed value isn't $0."])
        );

        return CommercialScenarioData::fromCommercialScenario(
            tap($commercialScenario)->update(
                UpdateCommercialScenarioData::from($request)->toArray()
            )
        );
    }
}
