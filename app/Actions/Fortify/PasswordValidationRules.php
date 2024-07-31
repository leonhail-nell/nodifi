<?php

namespace App\Actions\Fortify;

use Illuminate\Validation\Rules\Password as PasswordRule;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    protected function passwordRules(): array
    {
        return ['required', 'string', PasswordRule::defaults(), 'confirmed'];
    }
}
