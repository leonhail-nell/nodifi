<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Enablement\Actions\GetBoxTokenForApplication;
use App\Enablement\Data\Responses\ApplicationFilesData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class ApplicationFilesController extends Controller
{
    #[Operation('Get Application Files')]
    #[Tag(ApiGroup::Enablement->value)]
    #[Response(ApplicationFilesData::class)]
    public function __invoke(
        Application $application,
        GetBoxTokenForApplication $getBoxTokenForApplication,
    ) {
        if (is_null($application->box)) {
            CreateFoldersForApplication::dispatch($application);
        }

        $folderId = (string) $application->box?->folder ?: '';

        return ApplicationFilesData::from([
            'boxReady' => filled($folderId),
            'boxFolder' => $folderId,
            'boxToken' => $getBoxTokenForApplication($application, collect([
                BoxScope::BaseExplorer,
                BoxScope::ItemDownload,
                BoxScope::ItemUpload,
                BoxScope::ItemDelete,
                BoxScope::ItemRename,
            ])->toArray()),
        ]);
    }
}
