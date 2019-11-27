<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Models\Application\Person;
use Illuminate\Http\Request;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class PeopleController extends ApiController
{
    public function list()
    {
        return $this->jsonApi->init(Fetch::make(new Person))->response();
    }

    public function create(Request $request)
    {
        $person = new Create(Person::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new Person, $person->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new Person, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new Person, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $person = new Update(Person::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Person, $person->make()->id))->response();
    }
}
