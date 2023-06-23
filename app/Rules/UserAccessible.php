<?php

namespace App\Rules;

use App\Actions\Users\GetAccessibleUsers;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Request;

class UserAccessible implements ValidationRule
{
    private const MESSAGE = 'The user is not accessible.';

    public function __construct(private GetAccessibleUsers $getAccessibleUsers, private Request $request)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->request->user()) {
            $fail(static::MESSAGE);
        }

        if (! filled($this->getAccessibleUsers->__invoke($this->request->user())
            ->toCollection()
            ->firstWhere('id', $value))) {
            $fail(static::MESSAGE);
        }
    }
}
