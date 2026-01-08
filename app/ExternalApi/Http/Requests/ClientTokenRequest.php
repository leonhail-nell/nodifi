<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Requests;

use App\Enums\RequestHeader;
use App\ExternalApi\Http\Concerns\HasTokenClient;
use App\Models\Application\Group;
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

    public function group(): Group
    {
        return once(fn () => Group::findOrFail($this->header(RequestHeader::NodifiGroupId->value)));
    }

    protected function checkAuthorization(): Response
    {
        // If we have a user on the guard, we should scrub the headers and return.
        // When using a PAT, we must use the auth user and their default group.
        if (! is_null($this->guard()->user())) {
            $this->headers->remove(RequestHeader::NodifiGroupId->value);
            $this->headers->remove(RequestHeader::NodifiUserId->value);

            return Response::allow();
        }

        // If we've got this far, we're using client credentials, so the relevant
        // user/group headers must exist in order to to authorise the request.
        if ($this->missingRequiredHeaders()) {
            return Gate::denyWithStatus(403, 'Missing request headers.');
        }

        // If the group and user headers have been sent, we need to ensure that
        // those entities are accessible to the request client - not the user.
        if ($this->checkClientAccessibility() === false) {
            return Gate::denyWithStatus(403, 'Group or user inaccessible.');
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

    protected function requiredHeaders(): array
    {
        return [
            RequestHeader::NodifiGroupId->value,
            RequestHeader::NodifiUserId->value,
        ];
    }

    protected function requiresUser(): bool
    {
        return true;
    }

    protected function resolveClientUser(): bool
    {
        if ($this->guard()->hasUser()) {
            return true;
        }

        if (! $this->requiresUser()) {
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

    private function checkClientAccessibility(): bool
    {
        return $this->client()->groups()
            ->where('groups.id', '=', $this->header(RequestHeader::NodifiGroupId->value))
            ->when(
                $this->requiresUser(),
                fn (Builder $query) => $query->whereHas('users', fn (Builder $query) => $query->active()->where([
                    ['users.id', '=', $this->header(RequestHeader::NodifiUserId->value)],
                ]))
            )
            ->exists();
    }

    private function missingRequiredHeaders(): bool
    {
        $requiredHeaders = collect($this->requiredHeaders())->map(strtolower(...));

        return collect($this->headers->all())
            ->keys()
            ->intersect($requiredHeaders)
            ->filter(fn (string $header) => filled($this->header($header)))
            ->count() !== $requiredHeaders->count();
    }
}
