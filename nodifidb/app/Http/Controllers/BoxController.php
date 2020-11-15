<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Helpers\Boxapi\BoxAppUser;

class BoxController extends Controller
{
    public function testBoxAPI(Request $request){
        $box = new BoxAppUser();
        $folder_items = $box->getFolderItems(env('BOX_FOLDER_ID'));
        dd($folder_items);
    } 
}
