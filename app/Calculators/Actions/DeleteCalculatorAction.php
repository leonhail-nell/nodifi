<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Models\Application\Calculator;

class DeleteCalculatorAction
{
    public function __invoke(Calculator $calculator)
    {
        // Delete any analysis attached to the calculator
        $calculator->analysis()->delete();

        // Detach any parties from the calculator (but don't delete the parties themselves)
        $calculator->businesses()->detach();
        $calculator->people()->detach();

        // Delete the calculator itself
        $calculator->delete();
    }
}
