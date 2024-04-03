<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Box\Box;
use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Data\Applications\ApplicationListData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Inertia\Inertia;

class ApplicationFilesController extends Controller
{
    public function __invoke(
        Application $application,
        Box $boxClient,
    ) {
        $this->authorize('view', $application);

        if (is_null($application->box)) {
            CreateFoldersForApplication::dispatch($application);
        }

        $folderId = (string) $application->box?->folder ?: '';

        $boxScopes = collect([
            BoxScope::BaseExplorer,
            BoxScope::ItemDownload,
            BoxScope::ItemUpload,
        ])
            ->pushWhen($application->target?->isLender(), BoxScope::ItemDelete)
            ->toArray();

        return Inertia::render('Applications/ApplicationFilesPage', [
            'application' => ApplicationListData::from($application),
            'boxReady' => filled($folderId),
            'boxFolder' => $folderId,
            'boxToken' => $folderId ? $boxClient->scopedToken($folderId, $boxScopes) : '',
        ]);
    }
}
