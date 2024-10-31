<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Requests;

use App\Enums\LenderSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveLoanDetailsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'lender' => [
                'required',
                Rule::enum(LenderSlug::class),
            ],
        ];
    }
}
