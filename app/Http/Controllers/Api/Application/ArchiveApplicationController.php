<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;

class ArchiveApplicationController
{
    #[Operation('Archive Application')]
    #[Tag('Applications')]
    #[OpenApiResponse(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(Application $application)
    {
        $application->update([
            'archived_at' => Date::now(),
        ]);

        return response()->noContent();
    }
}
