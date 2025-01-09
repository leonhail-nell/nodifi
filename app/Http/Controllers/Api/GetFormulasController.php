<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\FormulaData;
use App\Models\Application\Formula;
use Illuminate\Support\Collection;

class GetFormulasController
{
    /**
     * @return \Illuminate\Support\Collection<\App\Data\FormulaData>
     */
    public function __invoke(): Collection
    {
        return Formula::active()
            ->orderBy('created_at')
            ->get()
            ->map(FormulaData::fromFormula(...));
    }
}
