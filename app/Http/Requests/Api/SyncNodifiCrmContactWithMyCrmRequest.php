<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Salesforce\Enums\SalesforceObject;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SyncNodifiCrmContactWithMyCrmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => [
                'required',
                'string',
            ],
            'type' => [
                'required',
                Rule::enum(SalesforceObject::class),
            ],
            'userId' => [
                'required',
                'numeric',
                Rule::exists(User::class, 'id')->where('active', 1)->whereNotNull('mycrm_id'),
            ],
        ];
    }
}
