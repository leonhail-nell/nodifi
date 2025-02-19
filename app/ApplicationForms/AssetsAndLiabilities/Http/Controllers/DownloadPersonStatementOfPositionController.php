<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Documents\Documents;
use App\Documents\StatementOfPosition;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class DownloadPersonStatementOfPositionController
{
    public function __invoke(
        Application $application,
        Documents $documents,
        ?Person $person = null,
    ) {
        return $documents
            ->generatePdf(new StatementOfPosition(
                name: (filled($person) ? $person->name : $application->name) ?: 'Applicant',
                input: $this->getInput($application, $person),
                logoPath: Auth::user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }

    private function getInput(Application $application, ?Person $person): Input
    {
        return match (true) {
            filled($person) => Input::fromPerson($person),
            filled($primary = $application->primaryApplicant()) && filled($secondary = $application->secondaryPerson()) => Input::fromHouseHold($primary, $secondary),
            default => throw ValidationException::withMessages([
                'person' => 'Person needs to exist on the application to generate a statement of position.',
            ]),
        };
    }
}
