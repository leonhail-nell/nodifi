<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enablement\Actions\GetLimitedScopeBoxTokenForFolder;
use App\Enablement\Data\Responses\ApplicationFilesData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;

class ApplicationFilesController extends Controller
{
    public function __invoke(
        Application $application,
        GetLimitedScopeBoxTokenForFolder $getLimitedScopeBoxTokenForFolder,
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
            'boxToken' => filled($folderId) ? $getLimitedScopeBoxTokenForFolder($folderId) : null,
        ]);
    }
}
