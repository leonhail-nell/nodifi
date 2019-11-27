<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Occupancy;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class OccupanciesController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Occupancy))->response();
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

    public function update(Request $request, $id)
    {
        $occupancy = new Update(Occupancy::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Occupancy, $occupancy->make()->id))->response();
    }
}
