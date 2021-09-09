<?php

namespace App\Http\Helpers;

use Illuminate\Support\Facades\Log;

class BoxHelpers
{

    public static function createFolderHierarchy($boxAPI,$folders,$folder_items,$folder_id)
    {   
        foreach ($folders as $folder_name) {
            $folder_id = self::folderHierarchyProcess($boxAPI,$folder_items['entries'],$folder_name,$folder_id);
            $folder_items = $boxAPI->getFolderItems($folder_id);
        }
        
        $b2c_folder_items = $boxAPI->getFolderItems($folder_id);
        Log::info("b2c Folder Items",$b2c_folder_items);
        
        $b2c_folder_id = self::folderHierarchyProcess($boxAPI,$b2c_folder_items['entries'],"CLIENT FILES",$folder_id);
        
        return array($folder_id, $b2c_folder_id);
        
    }
    
    public static function folderHierarchyProcess($boxAPI,$folder_list,$folder_name,$folder_id){
        
        if(empty($folder_list)){
            $new_folder = $boxAPI->createFolder($folder_name,$folder_id);
            $folder = json_decode($new_folder);
            $folder_id = $folder->id;
        } else {
            $result = self::searchFolder($folder_name,$folder_list,$folder_id);
            if(is_array($result)){
                $new_folder = $boxAPI->createFolder($folder_name,$result[1]);
                $folder = json_decode($new_folder);
                $folder_id = $folder->id;
            } else {
                $folder_id = $result;
            }
        }
        
        return $folder_id;
    }
    
    public static function searchFolder($name, $folders,$folder_id)
    {
        foreach ($folders as $key => $data) {
            if ($data['name'] === $name) {
                return $data['id'];
            }
        }
        return array("not found",$folder_id);
     }

}

?>