<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Http\Requests\AddIntroducerToIndividualRequest;
use App\Crm\Individuals\Actions\AddIntroducerToIndividual;
use App\Crm\Individuals\Data\Responses\IndividualIntroducerData;
use App\Crm\Individuals\Exceptions\IntroducerException;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AddIntroducerToIndividualController
{
    public function __invoke(
        AddIntroducerToIndividualRequest $request,
        Individual $individual,
        AddIntroducerToIndividual $addIntroducerToIndividual,
    ) {
        $introducerGroup = Organisation::findOrFail($request->string('organisationId')->value())
            ->introducerGroup ?: throw new RuntimeException('Missing introducer group.');

        try {
            $user = $addIntroducerToIndividual->__invoke($individual, $introducerGroup);

            return IndividualIntroducerData::fromUser($user, $individual);
        } catch (IntroducerException $e) {
            throw ValidationException::withMessages([
                $e->field => $e->getMessage(),
            ]);
        }
    }
}
