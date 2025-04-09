<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Nodifi\Enum\Kinds\Purchase;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePolicyRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => [
                'required',
                Rule::in([
                    Purchase::insurance()->value,
                    Purchase::warranty()->value,
                ]),
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
            'provider' => [
                'nullable',
                'string',
            ],
            'isFinanced' => [
                'boolean',
            ],
            'premium' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }
}
