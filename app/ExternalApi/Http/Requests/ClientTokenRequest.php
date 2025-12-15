<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests;

use App\Enums\RequestHeader;
use App\ExternalApi\Http\Concerns\HasTokenClient;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

abstract class ClientTokenRequest extends FormRequest
{
    use HasTokenClient;

    protected function checkAuthorization(): Response
    {
        // If we have a user on the guard, we should scrub the headers and return.
        // When using a PAT, we must use the auth user and their default group.
        if (! is_null($this->guard()->user())) {
            $this->headers->remove(RequestHeader::NodifiGroupId->value);
            $this->headers->remove(RequestHeader::NodifiUserId->value);

            return Response::allow();
        }

        // If we've got this far, we're using client credentials, so the group
        // and user headers must exist in order to to authorise the request.
        if (blank($this->headers->get(RequestHeader::NodifiGroupId->value)) ||
            blank($this->headers->get(RequestHeader::NodifiUserId->value))
        ) {
            return Gate::denyWithStatus(403, 'Missing request headers.');
        }

        // If the group and user headers have been sent, we need to ensure that
        // those entities are accessible to the request client - not the user.
        if ($this->headers->get(RequestHeader::NodifiGroupId->value) &&
            $this->headers->get(RequestHeader::NodifiUserId->value) &&
            $this->checkUserAccessibleToClient() === false
        ) {
            return Gate::denyWithStatus(403, 'User inaccessible.');
        }

        return Response::allow();
    }

    protected function failedAuthorization()
    {
        throw new AuthorizationException('This action is unauthorised.');
    }

    protected function passesAuthorization()
    {
        $this->checkAuthorization()->authorize();

        if (! $this->resolveClientUser()) {
            return false;
        }

        return parent::passesAuthorization();
    }

    protected function resolveClientUser(): bool
    {
        if ($this->guard()->hasUser()) {
            return true;
        }

        try {
            $this->guard()->setUser(
                User::active()->where([
                    'id' => $this->headers->get(RequestHeader::NodifiUserId->value),
                    'default_group_id' => $this->headers->get(RequestHeader::NodifiGroupId->value),
                ])->sole()
            );
        } catch (ModelNotFoundException) {
            return false;
        }

        return true;
    }

    private function checkUserAccessibleToClient(): bool
    {
        return $this->client()->groups()
            ->where('groups.id', '=', $this->header(RequestHeader::NodifiGroupId->value))
            ->whereHas('users', fn (Builder $query) => $query->active()->where([
                ['users.id', '=', $this->header(RequestHeader::NodifiUserId->value)],
            ]))
            ->exists();
    }
}
