<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Occupancy;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;

class OccupanciesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Occupancy::all())->response();
    }

    public function create(Request $request)
    {
        $occupancy = new Create(Occupancy::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Occupancy, $occupancy->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Occupancy, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Occupancy, $id))->response(true);
    }
}
