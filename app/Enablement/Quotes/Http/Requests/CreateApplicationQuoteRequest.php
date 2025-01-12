<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Requests;

use App\Enablement\Quotes\Enums\ApplicationQuoteType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateApplicationQuoteRequest extends FormRequest
{
    public function rules()
    {
        return [
            'type' => [
                Rule::enum(ApplicationQuoteType::class),
            ],
        ];
    }
}
