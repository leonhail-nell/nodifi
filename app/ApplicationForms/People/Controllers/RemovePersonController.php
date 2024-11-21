<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Actions\RemovePersonFromLoan;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class RemovePersonController
{
    #[Attributes\Operation(
        name: 'Remove Person',
        description: 'Removes the person from the application by disconnecting it from the loan in the part tree.'
    )]
    #[Attributes\Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        Person $person,
        RemovePersonFromLoan $removePersonFromLoan,
    ) {
        $removePersonFromLoan($person);

        return response()->noContent();
    }
}
