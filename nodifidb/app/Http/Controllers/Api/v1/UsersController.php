<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Application\User;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function create(Request $request)
    {
        dd();
        $response = [];

        if($user = User::insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ])) {
            $response['type'] = 'user';
            $response['id'] = $user->id;
        } else {
            $response['error'] = 'Some error';
        }

        return $response;
    }
}
