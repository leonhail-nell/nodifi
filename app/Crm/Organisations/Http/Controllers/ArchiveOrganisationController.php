<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Models\Crm\Organisation;

class ArchiveOrganisationController
{
    public function __invoke(Organisation $organisation)
    {
        if ($organisation->isNotArchived()) {
            $organisation->update([
                'archived_at' => now(),
            ]);
        }

        return response()->noContent();
    }
}
