<?php

namespace App\Rules;

use App\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SingleConnectorOfType implements Rule
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function passes($attribute, $value)
    {
        if (! $owner = $this->owner()) {
            // If the user is invalid it should be validated in other rules.
            return true;
        }

        return $owner
            ->ownedConnectors()
            ->whereHas('type', fn (Builder $query) => $query->where('slug', $value))
            ->doesntExist();
    }

    public function message()
    {
        return 'User already has a connector for this connector type.';
    }

    private function owner(): ?User
    {
        if (! is_array($this->request->input('users')) || ! $this->request->filled('users')) {
            return null;
        }

        return User::firstWhere('id', $this->request->input('users.0'));
    }
}
