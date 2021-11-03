<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Controllers\FileExpireController;

class MoveFileTestController extends Controller
{
    public function index(Request $request)
    {
        // FileExpireController::moveExpireFiles();
        $tenants = tenancy()->all();
        $folders = ['bids','quote-pdf', 'application-pdf'
        ];
        $checkTenants = array();
        
        foreach ($tenants as $tenant) {
            
            foreach ($folders as $folder) {

                $folderPath = base_path("public/tenant/".$tenant->id."/files/".$folder);
                
                // Log::debug("folderPath:",array('folder' => $folderPath));
                
                if(file_exists($folderPath)){
                    if(FileExpireController::is_dir_empty($folderPath)){
                        $checkTenants[$tenant->name][$folder] = "Files successfully moved to expired-files folder.";
                    } else {
                        $checkTenants[$tenant->name][$folder] = "Files failed to moved. The files might just created a while ago.";
                    }
                } else {
                    $checkTenants[$tenant->name][$folder] = "Doesn't exist in your public/tenant/".$tenant->id." folder";
                }
            }
            
        }
        
        dd($checkTenants);
    }
}
