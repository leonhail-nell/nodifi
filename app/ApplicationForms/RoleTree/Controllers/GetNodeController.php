<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Part;
use Illuminate\Support\Facades\Gate;

final class GetNodeController extends Controller
{
    public function __invoke(
        Application $application,
        Part $part,
    ) {
        Gate::authorize('view', $application);

        return NodeData::from($part);
    }
}
