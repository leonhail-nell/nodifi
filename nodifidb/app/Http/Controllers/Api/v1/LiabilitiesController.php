<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Liability;
use Illuminate\Http\Request;

class LiabilitiesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Liability::all())->response();
    }

    public function create(Request $request)
    {
        $liability = new Liability();
        $liability = $this->mapInputToModelFields($liability, $request->data['attributes']);
        $liability->save();

        return $this->jsonApi->init($liability)->response(true);
    }
}
