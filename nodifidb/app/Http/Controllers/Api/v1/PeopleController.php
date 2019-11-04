<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Person;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function list()
    {
        return $this->jsonApi->init(Person::all())->response();
    }

    public function create(Request $request)
    {
        $person = new Person();
        $person = $this->mapInputToModelFields($person, $request->data['attributes']);
        $person->save();

        return $this->jsonApi->init($person)->response(true);
    }
}
