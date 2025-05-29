<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Income;
use App\Models\Application\Person;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Incomes extends Component
{
    public function __construct(
        private Person $person,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.incomes', [
            'person' => $this->person,
            'totalMonthlyIncome' => $this->person->total_monthly_income,
            'currentIncomes' => $this->person->incomes->reject(fn (Income $income) => $income->isPrevious()),
            'previousIncomes' => $this->person->incomes->filter(fn (Income $income) => $income->isPrevious()),
        ]);
    }
}
