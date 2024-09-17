<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\CalculationEngine;

class AssociatesCalculation extends LixiAction
{
    public function execute(): void
    {
        if ($this->getApplication()->leads()->exists()) {
            return;
        }

        CalculationEngine::calculateValuesInApplication($this->getApplication());
    }
}
