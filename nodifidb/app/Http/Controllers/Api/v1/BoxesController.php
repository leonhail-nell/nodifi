<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Box;
use Illuminate\Http\Request;

class BoxesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Box::all())->response();
    }

    public function create(Request $request)
    {
        $box = new Box();
        $box = $this->mapInputToModelFields($box, $request->data['attributes']);
        $box->save();

        return $this->jsonApi->init($box)->response(true);
    }
}
