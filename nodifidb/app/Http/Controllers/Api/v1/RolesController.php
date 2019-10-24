<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Application\Role;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    public $create_validations = [
        'name' => 'required|string|unique:roles'
    ];

    public function list()
    {
        return $this->jsonApi->init(Role::all())->response();
    }

    public function create(Request $request)
    {
        $role = new Role();
        $role->name = $request->name;
        $role->save();

        return $this->jsonApi->init($role)->response(true);
    }
}
