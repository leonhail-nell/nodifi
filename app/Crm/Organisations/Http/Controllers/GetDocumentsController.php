<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\FolderData;
use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Enablement\Actions\GetLimitedScopeBoxTokenForFolder;
use App\Models\Crm\Organisation;

final readonly class GetDocumentsController
{
    public function __invoke(
        Organisation $organisation,
        GetLimitedScopeBoxTokenForFolder $getLimitedScopeBoxTokenForFolder,
    ) {
        $folderId = $organisation->box_folder_id;

        if (is_null($folderId)) {
            CreateBoxFolderForCrmEntity::dispatch($organisation);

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
