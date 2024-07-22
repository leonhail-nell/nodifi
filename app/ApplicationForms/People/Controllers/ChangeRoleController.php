<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\People\Actions\ReattachPersonToLoan;
use App\ApplicationForms\People\Requests\ChangeRoleRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\PartTree\PartTree;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class ChangeRoleController
{
    #[Operation(
        name: 'Change Role',
        description: "Change the person's role in the application."
    )]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Request(ChangeRoleRequest::class)]
    #[Response(PersonData::class)]
    public function __invoke(
        ChangeRoleRequest $request,
        Application $application,
        Person $person,
        ReattachPersonToLoan $reattachPerson,
    ) {
        $kind = Part::from($request->input('partKind'));
        $applicants = $person->application->people->filter->isApplicant();

        throw_if(
            PartTree::make($person->application)->doesntHave($person),
            ValidationException::withMessages([
                'person' => "Cannot change role as person {$person->display_name} is not attached to this application.",
            ])
        );

        throw_if(
            $kind->isNonBorrowingSpouse()
            && $applicants->count() === 1
            && $applicants->contains('id', $person->id),
            ValidationException::withMessages([
                'person' => "Cannot change role as person {$person->display_name} is the only applicant on this application.",
            ])
        );

        return PersonData::fromPerson($reattachPerson($person, $kind));
    }
}
