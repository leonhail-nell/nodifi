<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\TenantUserHelpers;
use Illuminate\Http\Request;
use App\Models\Application\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{

    public $create_validations = [
        'name'     => 'required',
        'email'    => 'required|email|unique:users',
        'password' => 'required'
    ];

    public function list(Request $request)
    {
        $users = User::all();

        return $this->jsonApi->init($users)->response();
    }

    public function create(Request $request)
    {
        $response = [];

        if ($user = User::insertGetId([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ])) {
            $response['type'] = 'user';
            $response['id']   = $user;
        } else {
            $response['error'] = 'Some error';
        }

        return $response;
    }

    public function login(Request $request)
    {
        $tenantUser = new TenantUserHelpers();

        $credentials                = new \stdClass();
        $credentials->client_id     = $request->client_id;
        $credentials->client_secret = $request->client_secret;
        $credentials->username      = $request->username;
        $credentials->password      = $request->password;

        $response['oauth_authorization'] = json_decode($tenantUser->getApiAuthorizationFields($request->fullUrl(), $credentials));
        $response['tenant_domain']       = $tenantUser->domain;

        return $response;
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        $response = [];
        $response['data']['type'] = 'auths';

        return $response;
    }
}
