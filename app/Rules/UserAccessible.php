<?php

namespace App\Rules;

use App\Actions\Users\GetAccessibleUsers;
use Auth;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UserAccessible implements ValidationRule
{
    private const MESSAGE = 'The user is not accessible.';

    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Auth::check()) {
            $fail(static::MESSAGE);
        }

        if (! filled($this->getAccessibleUsers->__invoke(Auth::user())
            ->toCollection()
            ->firstWhere('id', $value))) {
            $fail(static::MESSAGE);
        }
    }
}
