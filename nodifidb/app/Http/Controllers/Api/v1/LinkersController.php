<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Linker;
use Illuminate\Http\Request;

class LinkersController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Linker::all())->response();
    }

    public function create(Request $request)
    {
        $linker = new Linker();
        $linker = $this->mapInputToModelFields($linker, $request->data['attributes']);
        $linker->save();

        return $this->jsonApi->init($linker)->response(true);
    }
}
