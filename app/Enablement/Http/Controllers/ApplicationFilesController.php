<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Enablement\Actions\GetBoxTokenForApplication;
use App\Enablement\Data\Responses\ApplicationFilesData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;

class ApplicationFilesController extends Controller
{
    public function __invoke(
        Application $application,
        GetBoxTokenForApplication $getBoxTokenForApplication,
    ) {
        if (is_null($application->box)) {
            Log::info('Dispatching `CreateFoldersForApplication` job for `{application}` from `{class}`.', [
                'application' => $application->guid,
                'class' => self::class,
            ]);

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
