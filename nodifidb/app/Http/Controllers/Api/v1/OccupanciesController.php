<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Occupancy;
use Illuminate\Http\Request;

class OccupanciesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Occupancy::all())->response();
    }

    public function create(Request $request)
    {
        $occupancy = new Occupancy();
        $occupancy = $this->mapInputToModelFields($occupancy, $request->data['attributes']);
        $occupancy->save();

        return $this->jsonApi->init($occupancy)->response(true);
    }
}
