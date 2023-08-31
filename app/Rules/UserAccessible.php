<?php

namespace App\Rules;

use App\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class UserAccessible implements ValidationRule
{
    private const MESSAGE = 'The user is not accessible.';

    public function __construct(private Request $request)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->request->user()) {
            $fail(static::MESSAGE);
        }

        if (! User::accessible($this->request->user())->where('id', $value)->exists()) {
            $fail(static::MESSAGE);
        }
    }
}
