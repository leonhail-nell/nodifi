<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Type;
use Illuminate\Http\Request;

class TypesController extends Controller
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
        $type = new Type();
        $this->mapInputToModelFields($type, $request->data['attributes']);
        $type->save();

        return $this->jsonApi->init($type)->response(true);
    }
}
