<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Helpers\Boxapi\BoxAppUser;

class BoxController extends Controller
{
    public function upload(Request $request){
        
        $boxAPI = new BoxAppUser();
        $parentFolderId = 40302946110;
        $tenant = "phpunit.nodifidb.test";
        $org = "Nodifi";
        $resource = "applications";
        $guid = "708883ce-here-4d48-bcbd-c4d8sas59sa7";
        
        
        $box_path = "nodifi-cloud/".$tenant."/".$org."/".$resource."/".$guid;
        $box_folders = explode("/",$box_path);
        $parent_folder_items = $boxAPI->getFolderItems($parentFolderId);
        
        $last_folder = $this->createFolderHierarchy($boxAPI,$box_folders,$parent_folder_items,$parentFolderId);
        
        return [ "folder_id" => $last_folder,
                 "token" => $boxAPI->get_token()];
                 
    } 
    
    public function createFolderHierarchy($boxAPI,$folders,$folder_items,$folder_id)
    {   
        foreach ($folders as $folder_name) {
            
            if(empty($folder_items['entries'])){
                $new_folder = $boxAPI->createFolder($folder_name,$folder_id);
                $folder = json_decode($new_folder);
                $folder_id = $folder->id;
            } else {
                $result = $this->searchFolder($folder_name,$folder_items['entries'],$folder_id);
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
        
        return $folder_id;
        
    }
    
    public function searchFolder($name, $folders,$folder_id) {
        foreach ($folders as $key => $data) {
            if ($data['name'] === $name) {
                return $data['id'];
            }
        }
        return array("not found",$folder_id);
     }
}
