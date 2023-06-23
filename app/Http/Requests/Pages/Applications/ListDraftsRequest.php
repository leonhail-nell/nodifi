<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Http\Requests\Pages\ListApplicationsRequest;

class ListDraftsRequest extends ListApplicationsRequest
{
    protected $redirectRoute = 'inertia.applications.drafts';
}
