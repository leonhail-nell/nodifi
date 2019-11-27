<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Group;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class GroupsController extends ApiController
{

    public $create_validations = [
        'slug' => 'required|string|unique:groups',
        'name' => 'required|string|unique:groups'
    ];

    public function list()
    {
        return $this->jsonApi->init(Group::all())->response();
    }

    public function create(Request $request)
    {
        $role = new Create(Group::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Group, $role->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Group, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Group, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $role = new Update(Role::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Group, $role->make()->id))->response();
    }
}
