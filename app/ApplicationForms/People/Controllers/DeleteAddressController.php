<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Illuminate\Http\Response as HttpResponse;

class DeleteAddressController extends Controller
{
    public function __invoke(Application $application, Person $person, Occupancy $occupancy)
    {
        $this->removeAccommodationExpenses($person, $occupancy);

        $occupancy->delete();

        return response(status: HttpResponse::HTTP_NO_CONTENT);
    }

    public function removeAccommodationExpenses(Person $person, Occupancy $occupancy): void
    {
        if (is_null($occupancy->address)) {
            return;
        }

        Expense::forPersonAndAddress(
            $person,
            $occupancy->address
        )
            ->get()
            ->filter->isAccommodationExpense()
            ->each->delete();
    }
}
