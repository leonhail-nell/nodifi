<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Enums\IdInformationType;
use App\ApplicationForms\People\Actions\DeletePersonIdInformation;
use App\ApplicationForms\People\Requests\DeletePersonIdInformationRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;
use InvalidArgumentException;

final readonly class DeletePersonIdInformationController
{
    public function __invoke(
        DeletePersonIdInformationRequest $request,
        Application $application,
        Person $person,
        DeletePersonIdInformation $deletePersonIdInformation,
    ) {
        $deletePersonIdInformation->__invoke(
            person: $person,
            idInformationType: $request->enum('idType', IdInformationType::class) ?? throw new InvalidArgumentException('Invalid ID information type')
        );

        return response()->noContent();
    }
}
