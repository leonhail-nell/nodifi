<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Models\Crm\Individual;

final readonly class ArchiveIndividualController
{
    public function __invoke(Individual $individual)
    {
        $individual->archive();

        return response()->noContent();
    }
}
