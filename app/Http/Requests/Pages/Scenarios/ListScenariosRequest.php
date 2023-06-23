<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Scenarios;

use App\Http\Requests\Pages\ListApplicationsRequest;

class ListScenariosRequest extends ListApplicationsRequest
{
    protected $redirectRoute = 'inertia.scenarios.index';
}
