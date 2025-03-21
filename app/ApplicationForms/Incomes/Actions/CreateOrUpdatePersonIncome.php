<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;

final readonly class CreateOrUpdatePersonIncome
{
    public function __invoke(
        Person $person,
        Kinds\Income $kind,
        IncomeSituation $situation,
        ?Income $income = null,
    ): Income {
        $income = $income ?? Income::make();

        $income->forceFill([
            'kind_id' => $kind->value,
            'income_situation' => $situation->value,
            'application_id' => $person->application_id,
        ])->save();

        if ($situation->isCurrent()) {
            $this->resetCurrentIncomesToSecondary($person, $income);
        }

        if ($income->people->doesntContain($person)) {
            $income->people()->save($person);
        }

        return $income->refresh();
    }

    private function resetCurrentIncomesToSecondary(Person $person, Income $income): void
    {
        $person
            ->incomes()
            ->where('income_situation', IncomeSituation::current()->value)
            ->whereNot('id', $income->id)
            ->update(['income_situation' => IncomeSituation::secondary()->value]);
    }
}
