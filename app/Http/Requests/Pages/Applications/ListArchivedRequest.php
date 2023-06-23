<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Http\Requests\Pages\ListApplicationsRequest;

class ListArchivedRequest extends ListApplicationsRequest
{
    protected $redirectRoute = 'inertia.applications.archived';

    protected function sortFields(): array
    {
        return [
            'created_at',
            'updated_at',
            'archived_at',
        ];
    }
}
