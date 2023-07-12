<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidHex implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (preg_match('/^#(\d|[a-f]|[A-F]){6}$/', $value) !== 1) {
            $fail('Value is not a valid hex code');
        }
    }
}
