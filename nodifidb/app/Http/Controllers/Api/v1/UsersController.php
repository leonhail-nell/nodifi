<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\ApiController;
use App\Http\Helpers\GroupTenantHelpers;
use App\Http\Helpers\Response\Format\JsonApi\Response;
use App\Http\Helpers\TenantUserHelpers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Role;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Helpers\JsonApi\Create;
use App\Http\Helpers\JsonApi\Fetch;
use App\Http\Helpers\JsonApi\Delete;
use App\Http\Helpers\JsonApi\Update;

class UsersController extends ApiController
{

}
