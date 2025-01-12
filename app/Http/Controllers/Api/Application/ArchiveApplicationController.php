<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;

class ArchiveApplicationController
{
    public function __invoke(Application $application)
    {
        $application->update([
            'archived_at' => Date::now(),
        ]);

        return response()->noContent();
    }
}
