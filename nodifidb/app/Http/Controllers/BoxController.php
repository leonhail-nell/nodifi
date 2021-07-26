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
        };

        $guid = $app->guid;
        
        $box_path = "nodifi-cloud/".$domain."/".$org."/applications/PARTNER FOLDER - ".$guid;
        $box_folders = explode("/",$box_path);
        $parent_folder_items = $boxAPI->getFolderItems($parentFolderId);
        list($b2b_folder_id, $b2c_folder_id) = BoxHelpers::createFolderHierarchy($boxAPI,$box_folders,$parent_folder_items,$parentFolderId);
        
        $b2b_box_token = $boxAPI->get_token();
        $b2b_iframe_url = config('app.url')."/box/".$b2b_folder_id."/".$b2b_box_token;
        
        $b2c_box_token = $boxAPI->get_token();
        $b2c_iframe_url = config('app.url')."/box/".$b2c_folder_id."/".$b2c_box_token;
        
        return [
            "folder" => $b2b_folder_id,
            "token" => $b2b_box_token,
            "iframe_url" => $b2b_iframe_url,
            "b2c_folder" => $b2c_folder_id,
            "b2c_token" => $b2c_box_token,
            "b2c_iframe_url" => $b2c_iframe_url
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
