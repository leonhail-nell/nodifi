<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Models\UpdateIncomeData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\People\Data\Responses\PersonData;
use App\ApplicationForms\People\Requests\UpdatePersonRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdatePersonController extends Controller
{
    #[Operation('Update Person')]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Request(UpdatePersonRequest::class)]
    #[Response(PersonData::class)]
    public function __invoke(UpdatePersonRequest $request, Application $application, Person $person)
    {
        $person->update(UpdatePersonData::from($request)->toArray());

        if ($request->requiresIncome()) {
            $this->ensureCurrentIncomeExists($application, $person);
            $person->currentIncome()->update(UpdateIncomeData::from($request)->toArray());
        }

        return PersonData::from($person);
    }

    private function ensureCurrentIncomeExists(
        Application $application,
        Person $person,
    ) {
        if (filled($person->currentIncome())) {
            return;
        }

        $income = $person->incomes()->create([
            'kind_id' => (string) Kinds\Income::otherIncome(),
            'income_situation' => IncomeSituation::current()->value,
        ]);

        $income
            ->application()
            ->associate($application)
            ->save();

        $person->load('incomes');
    }
}
