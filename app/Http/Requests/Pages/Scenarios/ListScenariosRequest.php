<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Scenarios;

use App\Http\Requests\Pages\ListRequest;

class ListScenariosRequest extends ListRequest
{
    protected array $sortFields = ['created_at', 'updated_at'];

    protected $redirectRoute = 'inertia.scenarios.index';
}
