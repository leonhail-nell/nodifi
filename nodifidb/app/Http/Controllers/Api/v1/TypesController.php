<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Type;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class TypesController extends ApiController
{
    public $create_validations = [
        'name' => 'required|string|unique:types'
    ];

    public function list()
    {
        return $this->jsonApi->init(Type::all())->response();
    }

    public function create(Request $request)
    {
        $type = new Create(Type::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Type, $type->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Type, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Type, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $type = new Update(Type::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Type, $type->make()->id))->response();
    }
}
