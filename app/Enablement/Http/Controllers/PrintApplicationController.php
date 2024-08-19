<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\ConvertToFile;
use App\Data\FileDownloadData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class PrintApplicationController
{
    #[Attributes\Operation('Print Application')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(
        status: Response::HTTP_CREATED,
        schema: FileDownloadData::class,
    )]
    public function __invoke(
        Application $application,
        ConvertToFile $convertToFile,
    ) {
        return FileDownloadData::fromUri($convertToFile(
            application: $application,
            returnUrl: true,
        ));
    }
}
