<?php

namespace App\Http\Controllers;

use App\Http\Helpers\JsonApi\RequestResource;
use App\Nodifi\Services\EmailService;

class UsersController extends JsonApiController
{
    // runs this after the record is updated
    protected function updated($user, $request) {

        parent::updated($user, $request);

        $emailService = new EmailService($user);
        $emailService->run();
    }
}
