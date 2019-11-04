<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Asset;
use Illuminate\Http\Request;

class AssetsController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Asset::all())->response();
    }

    public function create(Request $request)
    {
        $asset = new Asset();
        $asset = $this->mapInputToModelFields($asset, $request->data['attributes']);
        $asset->save();

        return $this->jsonApi->init($asset)->response(true);
    }
}
