<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;

abstract class SaveIncomeAction
{
    abstract public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller;

    public function handle(
        IncomeFormTraveller $traveller,
        callable $next,
    ): IncomeFormTraveller {
        return $next($this->__invoke($traveller));
    }
}
