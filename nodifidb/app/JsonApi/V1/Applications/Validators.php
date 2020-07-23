<?php

namespace App\JsonApi\V1\Applications;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'applications';
    /*
     *  Custom messages
     *
     * */

    protected $messages = [
        'groups.required' => 'Group resource relationship is required.'
    ];
}
