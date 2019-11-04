<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Reference;
use Illuminate\Http\Request;

class ReferencesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Reference::all())->response();
    }

    public function create(Request $request)
    {
        $reference = new Reference();
        $reference = $this->mapInputToModelFields($reference, $request->data['attributes']);
        $reference->save();

        return $this->jsonApi->init($reference)->response(true);
    }
}
