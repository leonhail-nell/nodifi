<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Responses\IncomeOverviewData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Validation\ValidationException;

class GetIncomeOverviewController
{
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        throw_unless(
            PartTree::make($application)->has($person),
            ValidationException::withMessages([
                'person' => 'Provided person is not attached to application.',
            ])
        );

        return IncomeOverviewData::fromPerson($person);
    }
}
