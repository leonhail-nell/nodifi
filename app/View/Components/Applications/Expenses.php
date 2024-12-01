<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Person;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Expenses extends Component
{
    public function __construct(
        private Person $person,
    ) {}

    public function render(): View|Closure|string
    {
        $livingExpense = $this->person->expenses
            ->first->isLivingExpense();

        $livingExpenses = $livingExpense?->livingExpenses;

        $accommodationExpenses = $this->person->expenses
            ->filter->isAccommodationExpense();

        $owners = $livingExpense?->people->map->display_name->join(', ')
            ?: $this->person->display_name;

        return view('components.applications.expenses', [
            'owners' => $owners,
            'accommodationExpenses' => $accommodationExpenses,
            'livingExpense' => $livingExpense,
            'livingExpenses' => $livingExpenses,
        ]);
    }
}
