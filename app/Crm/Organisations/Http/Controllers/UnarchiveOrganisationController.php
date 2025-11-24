<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Models\Crm\Organisation;

class UnarchiveOrganisationController
{
    public function __invoke(Organisation $organisation)
    {
        $organisation->update([
            'archived_at' => null,
        ]);

        return response()->noContent();
    }
}
