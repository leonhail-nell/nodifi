<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Actions\CreateIndividual;
use App\Crm\Individuals\Data\Responses\IndividualData;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Crm\Individuals\Http\Requests\CreateIndividualRequest;
use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final readonly class CreateIndividualController
{
    public function __invoke(
        CreateIndividualRequest $request,
        CreateIndividual $createIndividual,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        try {
            $individual = $createIndividual->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroup,
                firstName: $request->input('firstName'),
                lastName: $request->input('lastName'),
                duplicatesChecked: $request->boolean('duplicatesChecked'),
                middleName: $request->input('middleName'),
                preferredName: $request->input('preferredName'),
                phone: $request->input('phone'),
                email: $request->input('email'),
            );

            CreateBoxFolderForCrmEntity::dispatch($individual);

            return IndividualData::fromIndividual($individual);
        } catch (UnacknowledgedDuplicateIndividualException) {
            throw ValidationException::withMessages([
                'duplicatesChecked' => 'You must acknowledge duplicates before creating an individual.',
            ]);
        }
    }
}
