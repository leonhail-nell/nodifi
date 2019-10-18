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

    public function auth(Request $request)
    {
        $tenantUser = new TenantUserHelpers();

        if ($tenantUser->isAuthorized($request->username, $request->password)) {

            $credentials                = new \stdClass();
            $credentials->client_id     = $request->client_id;
            $credentials->client_secret = $request->client_secret;

            $response['oauth_authorization'] = json_decode($tenantUser->getApiAuthorizationFields($request->fullUrl(), $credentials));
            $response['tenant_domain'] = $tenantUser->domain;
        } else {
            $response['error']['message'] = 'Invalid credentials';
        }

        return $response;
    }
}
