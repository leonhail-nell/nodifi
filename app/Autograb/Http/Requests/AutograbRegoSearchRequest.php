<?php

declare(strict_types=1);

namespace App\Autograb\Http\Requests;

use App\Enums\AuState;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AutograbRegoSearchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'state' => ['required', 'string', Rule::enum(AuState::class)],
        ];
    }
}
