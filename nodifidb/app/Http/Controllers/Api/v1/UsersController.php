<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Helpers\TenantUserHelpers;
use Illuminate\Http\Request;
use App\Models\Application\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class UsersController extends Controller
{

    public $create_validations = [
        'username' => 'required|unique:users',
        'email'    => 'required|email',
        'password' => 'required'
    ];

    public function __construct()
    {
        parent::__construct();

        $this->authorizeResource(User::class, 'create');
    }

    public function list()
    {

        return $this->jsonApi->init(User::all())->response();

/*
        $users = User::all()->toArray();

        return $users;
*/
    }

    public function create(Request $request)
    {
        $user = new Create(User::class, $request->user()->id, $request->all());

        return $this->jsonApi->init(Fetch::make(new User, $user->make()->id))->response(true);
    }

    public function item(Request $request, $id)
    {
        return $this->jsonApi->init(Fetch::make(new User, $id))->response();
    }

    public function delete($id)
    {
        return $this->jsonApi->init(Delete::make(new User, $id))->response(true);
    }

    public function update(Request $request, $id)
    {
        $user = new Update(User::class, $request->user()->id, $request->all(), $id);

        return $this->jsonApi->init(Fetch::make(new Role, $user->make()->id))->response();
    }

    public function login(Request $request)
    {
        $tenantUser = new TenantUserHelpers();

        $credentials                = new \stdClass();
        $credentials->client_id     = $request->client_id;
        $credentials->client_secret = $request->client_secret;
        $credentials->username      = $request->username;
        $credentials->password      = $request->password;

        $response['data']['type']                              = 'auths';
        $response['data']['id']                                = '';
        $response['data']['attributes']['oauth_authorization'] = json_decode($tenantUser->getApiAuthorizationFields($request->fullUrl(), $credentials));
        $response['data']['attributes']['tenant_domain']       = $tenantUser->domain;
        $response['data']['attributes']['api_url']             = json_decode($tenantUser->getApiUrls($response['data']['attributes']['oauth_authorization']->access_token, $tenantUser->domain));

        return $response;
    }

    public function getUrls(Request $request)
    {
        $groups = $request->user()->groups->toArray();

        $urls = [];

        foreach ($groups as $g) {
            $url = $request->domain . '/api/v1/' . strtolower($g['slug']);
            if ( ! in_array($url, $urls))
                $urls[$g['name']] = $url;
        }

        if (count($urls) == 0)
            $urls['default'] = $request->domain . '/api/v1';

        return $urls;
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        $response                 = [];
        $response['data']['type'] = 'auths';

        return $response;
    }
}
