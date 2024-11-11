<?php

namespace App\JsonApi\V1\Users;

use App\Enums\AuState;
use App\Http\Helpers\JsonApi\ValidatorsHelpers as Helper;
use App\JsonApi\V1\BaseValidators;
use Illuminate\Validation\Rule;

class Validators extends BaseValidators
{
    protected $resourceType = 'users';

    protected function rules($record = null): array
    {
        $rules = Helper::getStrictRules($this->resourceType);

        return array_merge($this->rules, $rules, [
            'state' => [
                Rule::enum(AuState::class),
            ],
        ]);
    }
}
