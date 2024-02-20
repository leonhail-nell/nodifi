<?php

namespace App\Rules;

use App\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SingleConnectorOfType implements ValidationRule
{
    public function __construct(
        protected Request $request,
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $owner = $this->owner()) {
            // If the user is invalid it should be validated in other rules.
            return;
        }

        if ($owner
            ->ownedConnectors()
            ->whereHas('type', fn (Builder $query) => $query->where('slug', $value))
            ->exists()) {
            $fail('User already has a connector for this connector type.');
        }
    }

    private function owner(): ?User
    {
        if (! is_array($this->request->input('users')) || ! $this->request->filled('users')) {
            return null;
        }

        return User::firstWhere('id', $this->request->input('users.0'));
    }
}
