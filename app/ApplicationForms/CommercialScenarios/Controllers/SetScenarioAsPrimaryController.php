<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\SetScenarioAsPrimaryAction;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use Illuminate\Validation\ValidationException;

class SetScenarioAsPrimaryController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        SetScenarioAsPrimaryAction $setScenarioAsPrimaryAction,
    ) {
        $lenderNames = $commercialScenario->commercialScenarioEntities
            ->flatMap->commercialScenarioFacilities
            ->pluck('proposed_lender')
            ->filter()
            ->unique()
            ->values();

        throw_if(
            ($lenderNames->count() > 1 || $lenderNames->count() === 0),
            ValidationException::withMessages(['primary-scenarios' => "Primary scenarios only allow for new funding or refinancing through a single lender. Any additional funds or updated facilities must also come from this sole lender if their proposed value isn't $0."])
        );

        return CommercialScenarioData::fromCommercialScenario(
            $setScenarioAsPrimaryAction($commercialScenario)
        );
    }
}
