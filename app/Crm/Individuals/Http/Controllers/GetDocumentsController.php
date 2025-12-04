<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\FolderData;
use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Enablement\Actions\GetLimitedScopeBoxTokenForFolder;
use App\Models\Crm\Individual;

final readonly class GetDocumentsController
{
    public function __invoke(
        Individual $individual,
        GetLimitedScopeBoxTokenForFolder $getLimitedScopeBoxTokenForFolder,
    ) {
        $folderId = $individual->box_folder_id;

        if (is_null($folderId)) {
            CreateBoxFolderForCrmEntity::dispatch($individual);

            return FolderData::make(
                folderId: null,
                token: null,
            );
        }

        return FolderData::make(
            folderId: $folderId,
            token: $getLimitedScopeBoxTokenForFolder->__invoke($folderId),
        );
    }
}
