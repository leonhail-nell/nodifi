<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\User;
use Illuminate\Http\Response;

trait AssertsApiEndpoints
{
    protected function assertAuthorisation(string $method, string $route, User $aUserThatIsNotAuthorised)
    {
        $this
            ->json($method, $route, [], $this->authenticateAs($aUserThatIsNotAuthorised))
            ->assertForbidden();
    }

    protected function assertAuthentication(string $method, string $route)
    {
        $this
            ->json($method, $route)
            ->assertUnauthorized();
    }

    protected function assertValidation(
        string $method,
        string $route,
        User $userToAuthenticate,
        array $payload,
        array $errorFields,
    ) {
        $this
            ->json($method, $route, $payload, $this->authenticateAs($userToAuthenticate))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertValidationFields(...$errorFields);
    }
}
