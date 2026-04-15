<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Integrations;

use App\Enums\RequestHeader;
use App\Exceptions\ClientAuthorizationException;
use App\Models\Application\Group;
use App\Models\Passport\Client;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Guards\TokenGuard;

abstract class ClientGroupFormRequest extends FormRequest
{
    /**
     * @throws ClientAuthorizationException
     */
    public function authorize(): bool
    {
        throw_unless($this->headersPresent(), ClientAuthorizationException::missingGroupOrUser());

        throw_unless($this->groupAndUserAccessible(), ClientAuthorizationException::inaccessibleGroupOrUserInactive());

        return true;
    }

    public function group(): Group
    {
        return Group::findOrFail($this->headers->get(RequestHeader::NodifiGroupId->value));
    }

    public function loanWriter(): User
    {
        return $this->retrieveUser();
    }

    public function referrer(): User
    {
        return $this->retrieveUser();
    }

    protected function groupAndUserAccessible(): bool
    {
        /** @var TokenGuard */
        $guard = Auth::guard('api');

        /** @var Client */
        $client = $guard->client();

        return $client->groups()
            ->where('groups.id', '=', $this->header(RequestHeader::NodifiGroupId->value))
            ->whereHas('users', function ($query) {
                $query->where([
                    ['users.id', '=', $this->header(RequestHeader::NodifiUserId->value)],
                    'active' => 1,
                ]);
            })
            ->exists();
    }

    protected function headersPresent(): bool
    {
        if (blank($this->headers->get(RequestHeader::NodifiGroupId->value))) {
            return false;
        }

        if (blank($this->headers->get(RequestHeader::NodifiUserId->value))) {
            return false;
        }

        return true;
    }

    private function retrieveUser(): User
    {
        return User::active()->findOrFail($this->headers->get(RequestHeader::NodifiUserId->value));
    }
}
