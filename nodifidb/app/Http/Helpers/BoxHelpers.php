<?php

namespace App\Http\Helpers;

class BoxHelpers
{

    public static function createFolderHierarchy($boxAPI,$folders,$folder_items,$folder_id)
    {   
        foreach ($folders as $folder_name) {
            
            if(empty($folder_items['entries'])){
                $new_folder = $boxAPI->createFolder($folder_name,$folder_id);
                $folder = json_decode($new_folder);
                $folder_id = $folder->id;
            } else {
                $result = self::searchFolder($folder_name,$folder_items['entries'],$folder_id);
                if(is_array($result)){
                    $new_folder = $boxAPI->createFolder($folder_name,$result[1]);
                    $folder = json_decode($new_folder);
                    $folder_id = $folder->id;
                } else {
                    $folder_id = $result;
                }
            }
            
            $folder_items = $boxAPI->getFolderItems($folder_id);
        }
        
        $applicant_folder = $boxAPI->createFolder("applicant",$folder_id);
        $child_folder = json_decode($applicant_folder);
        $child_folder_id = $child_folder->id;
        
        return array($folder_id, $child_folder_id);
        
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