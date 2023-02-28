<?php

namespace App\Http\Helpers;

use Illuminate\Support\Facades\Log;

class BoxHelpers
{
    public static function createFolderHierarchy($boxAPI, $folders, $folder_id, $guid)
    {
        foreach ($folders as $folder_name) {
            $folder_id = self::folderHierarchyProcess($boxAPI, $folder_name, $folder_id);

            if ($folder_name == 'applications') {
                $applicationFolderId = $folder_id;
            }
        }

        if (empty($folder_id) && isset($applicationFolderId)) {
            $folder_id = self::getB2CFolderId($boxAPI, $applicationFolderId, $guid);
        }

        $b2c_folder_id = self::folderHierarchyProcess($boxAPI, 'CLIENT FILES', $folder_id);

        return [$folder_id, $b2c_folder_id];
    }

    public static function folderHierarchyProcess($boxAPI, $folder_name, $folder_id)
    {
        $folderId = null;
        $response = $boxAPI->createFolder($folder_name, $folder_id);
        $responseArr = json_decode($response);

        if ($responseArr->type == 'error' && $responseArr->code == 'item_name_in_use') {
            // * get the folder Id

            $folderId = $responseArr->context_info->conflicts[0]->id;
        } else {
            if (isset($responseArr->id)) {
                $folderId = $responseArr->id;
            } else {
                Log::error('Unable to create a folder in Box ', [$responseArr]);
            }
        }

        Log::debug('Folder Id: '.$folderId.'Foler Name: '.$folder_name);

        return $folderId;
    }

    private static function getB2CFolderId($boxAPI, $parentFolderId, $guid)
    {
        $folders = $boxAPI->getFolderItems($parentFolderId);

        if (! empty(data_get($folders, 'entries'))) {
            $value = array_values(array_filter(data_get($folders, 'entries'), function ($item) use ($guid) {
                return $item['type'] === 'folder' && $item['name'] === 'PARTNER FOLDER - '.$guid;
            }));

            return ! empty(data_get($value[0], 'id')) ? data_get($value[0], 'id') : null;
        }

        return null;
    }
}
