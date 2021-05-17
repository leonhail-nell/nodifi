<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Models\Application\Application;

use App\Http\Helpers\BoxHelpers;


class BoxController extends Controller
{
    public function index($folder, $token)
    {
		
		view()->share('folder', $folder);

		view()->share('token', $token);
		
		return view('box.index');	
	}
    
    public function createFolder($application_id)
    {
        
        $boxAPI = new BoxAppUser();
        $parentFolderId = config('boxapi.folder_id');
        $host = request()->getHost();
        $tenant = tenancy()->findByDomain($host);
        $domain = $tenant->domains[0];
        
        $app = Application::find($application_id);

        $org = "Nodifi"; //default if guest user that has no organisation

        if ($app->creator != null) {
            $creator = $app->creator;
            $org = $creator->organisation->name;
            $b2b = $creator->userSetting->b2b;
        };

        $guid = $app->guid;
        
        $box_path = "nodifi-cloud/".$domain."/".$org."/applications/".$guid;
        $box_folders = explode("/",$box_path);
        $parent_folder_items = $boxAPI->getFolderItems($parentFolderId);
        list($parent_folder_id, $child_folder_id) = BoxHelpers::createFolderHierarchy($boxAPI,$box_folders,$parent_folder_items,$parentFolderId);
        $box_token = $boxAPI->get_token();
        // $folder_id = $parentFolderId;
        // $box_token = "sampletoken";
        $folder_id = ($b2b) ? $parent_folder_id : $child_folder_id; 
        
        $iframe_url = config('app.url')."/box/".$folder_id."/".$box_token;
        
        return [
            "folder" => $folder_id,
            "token" => $box_token,
            "iframe_url" => $iframe_url
        ];
       
    } 
    
    public function upload(Request $request)
    {
        $boxAPI = new BoxAppUser();
        $upload_files = $request->upload_files;
        $box_id = $request->folder_id;
        
        $boxAPI->uploadMultipleFile($upload_files,$box_id);
    }
}
