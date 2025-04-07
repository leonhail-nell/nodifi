<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Salesforce\Enums\SalesforceObject;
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
        ];
    }
}
