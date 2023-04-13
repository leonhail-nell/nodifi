<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\BaseValidators;
use CloudCreativity\LaravelJsonApi\Rules\HasOne;

class Validators extends BaseValidators
{
    protected $resourceType = 'parts';

    // overwrote rules because of custom rules
    protected function rules($record = null): array
    {
        return [
            // * NOTE: Might need to require application and kind in post/patch request
            // 'application' => [
            //     'required',
            //     new HasOne('applications'),
            // ],
            // 'kind' => [
            //     'required',
            //     new HasOne('kinds'),
            // ],
        ];
    }
}
