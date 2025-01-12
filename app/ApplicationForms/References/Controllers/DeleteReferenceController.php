<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Reference;

class DeleteReferenceController
{
    public function __invoke(Application $application, Reference $reference)
    {
        $reference->delete();

        return response()->noContent();
    }
}
