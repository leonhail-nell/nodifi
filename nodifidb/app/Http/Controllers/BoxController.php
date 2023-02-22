<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Http\Helpers\BoxHelpers;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class BoxController extends Controller
{
    public function index($folder, $token)
    {
        view()->share('folder', $folder);

        view()->share('token', $token);

        return view('box.index');
    }

    public function createFolder($application_id, $domain = null)
    {
        $boxAPI = App::make(BoxAppUser::class);
        $parentFolderId = config('boxapi.folder_id');

        // check if domain is set (from a job)
        if (! $domain) {
            $host = request()->getHost();
            $tenant = tenancy()
                ->model()
                ->with('domains')
                ->whereHas('domains', fn ($query) => $query->where('domain', $host))
                ->first();
            $domain = $tenant->domains->first()->domain;
        }

        $app = Application::find($application_id);

        $guid = $app->guid;

        $box_path = "nodifi-cloud/$domain/applications/PARTNER FOLDER - $guid";
        $box_folders = explode('/', $box_path);
        // $parent_folder_items = $boxAPI->getFolderItems($parentFolderId);
        [$b2b_folder_id, $b2c_folder_id] = BoxHelpers::createFolderHierarchy($boxAPI, $box_folders, $parentFolderId, $guid);

        $b2b_box_token = $boxAPI->get_token();
        $b2b_iframe_url = config('app.url').'/box/'.$b2b_folder_id.'/'.$b2b_box_token;

        $b2c_box_token = $boxAPI->get_token();
        $b2c_iframe_url = config('app.url').'/box/'.$b2c_folder_id.'/'.$b2c_box_token;

        return [
            'folder' => $b2b_folder_id,
            'token' => $b2b_box_token,
            'iframe_url' => $b2b_iframe_url,
            'b2c_folder' => $b2c_folder_id,
            'b2c_token' => $b2c_box_token,
            'b2c_iframe_url' => $b2c_iframe_url,
        ];
    }

    public function upload(Request $request)
    {
        $boxAPI = App::make(BoxAppUser::class);
        $upload_files = $request->upload_files;
        $box_id = $request->folder_id;

        $boxAPI->uploadMultipleFile($upload_files, $box_id);
    }

    public function getFilesInFolder($folderId): array
    {
        return App::make(BoxAppUser::class)->getFolderItems($folderId);
    }
}
