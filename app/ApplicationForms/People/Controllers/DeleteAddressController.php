<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Expenses\Concerns\FiltersExpenses;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class DeleteAddressController extends Controller
{
    use FiltersExpenses;

    #[Operation('Delete Address')]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, Person $person, Occupancy $occupancy)
    {
        $this->removeAccommodationExpenses($person, $occupancy);

        $occupancy->delete();

        return response(status: HttpResponse::HTTP_NO_CONTENT);
    }

    public function removeAccommodationExpenses(Person $person, Occupancy $occupancy): void
    {
        Expense::forPersonAndAddress(
            $person,
            $occupancy->address
        )
            ->get()
            ->filter($this->isAccommodationExpense(...))
            ->each->delete();
    }
}
