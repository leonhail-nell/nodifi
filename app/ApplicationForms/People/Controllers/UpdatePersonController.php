<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Models\UpdateIncomeData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\People\Data\Responses\PersonData;
use App\ApplicationForms\People\Requests\UpdatePersonRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class UpdatePersonController extends Controller
{
    #[Operation('Update Person')]
    #[Tag('Application Steps')]
    #[Request(UpdatePersonRequest::class)]
    #[Response(PersonData::class, status: HttpResponse::HTTP_CREATED)]
    public function __invoke(UpdatePersonRequest $request, Application $application, Person $person)
    {
        $this->authorize('update', $person);

        $this->ensureCurrentIncomeExists($person);

        $person->update(UpdatePersonData::from($request)->toArray());

        $person->currentIncome()->update(UpdateIncomeData::from($request)->toArray());

        return response(
            content: PersonData::from($person),
            status: HttpResponse::HTTP_CREATED
        );
    }

    private function ensureCurrentIncomeExists(Person $person): void
    {
        if (! is_null($person->currentIncome())) {
            return;
        }

        $person->incomes()->create([
            'income_situation' => IncomeSituation::current()->value,
        ]);

        $person->load('incomes');
    }
}
