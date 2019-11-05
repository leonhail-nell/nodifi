<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Liability;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;

class LiabilitiesController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Liability::all())->response();
    }

    public function create(Request $request)
    {
        $liability = new Create(Liability::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Liability, $liability->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Liability, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Liability, $id))->response(true);
    }
}
