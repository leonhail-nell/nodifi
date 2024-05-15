<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\People\Requests\CreatePersonRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CreatePersonController
{
    #[Operation('Create Person')]
    #[Tag(ApiGroup::People->value)]
    #[Request(CreatePersonRequest::class)]
    #[Response(PersonData::class)]
    public function __invoke(
        CreatePersonRequest $request,
        Application $application,
        SavePersonForApplication $savePerson,
    ) {
        $person = $savePerson(
            application: $application,
            personData: UpdatePersonData::fromCreatePersonRequest($request)
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->toLoan()
            ->as(Part::from($request->string('partKind')))
            ->save();

        return PersonData::fromPerson($person);
    }
}
