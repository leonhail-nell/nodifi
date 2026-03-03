<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Http\Requests\Api\Applications\UpdateApplicationDescriptionRequest;
use App\Models\Application\Application;

final class UpdateApplicationDescriptionController
{
    public function __invoke(
        UpdateApplicationDescriptionRequest $request,
        Application $application,
    ) {
        $application->update([
            'description' => $request->input('description'),
        ]);

        return response()->noContent();
    }
}
