<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Asset;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class AssetsController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Asset))->response();
    }

    public function create(Request $request)
    {
        $asset = new Create(Asset::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Asset, $asset->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Asset, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Asset, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $asset = new Update(Asset::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Asset, $asset->make()->id))->response();
    }
}
