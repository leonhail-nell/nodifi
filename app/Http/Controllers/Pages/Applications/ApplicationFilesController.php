<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Box\Box;
use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Data\Applications\ApplicationListData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ApplicationFilesController extends Controller
{
    public function __invoke(
        Application $application,
        Box $boxClient,
    ) {
        $this->authorize('view', $application);

        if (is_null($application->box)) {
            Log::info('Dispatching `CreateFoldersForApplication` job for `{application}` from `{class}`.', [
                'application' => $application->guid,
                'class' => self::class,
            ]);

            CreateFoldersForApplication::dispatch($application);
        }

        $folderId = (string) $application->box?->folder ?: '';

        $boxScopes = collect([
            BoxScope::BaseExplorer,
            BoxScope::ItemDownload,
            BoxScope::ItemUpload,
            BoxScope::ItemDelete,
            BoxScope::ItemRename,
        ])->toArray();

        return Inertia::render('Applications/ApplicationFilesPage', [
            'application' => ApplicationListData::from($application),
            'boxReady' => filled($folderId),
            'boxFolder' => $folderId,
            'boxToken' => $folderId ? $boxClient->scopedToken($folderId, $boxScopes) : '',
        ]);
    }
}
