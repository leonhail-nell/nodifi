<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('should forbid access to api root docs when env is not local', function (string $env, int $statusCode): void {
    app()->detectEnvironment(fn () => $env);

    $this->getJson('api/docs/v1')
        ->assertStatus($statusCode);
})->with('environmentProvider');

it('should forbid access to api docs when env is not local', function (string $env, int $rootStatusCode, int $nonRootStatusCode): void {
    app()->detectEnvironment(fn () => $env);

    $this->getJson('api/docs/v1/introduction')
        ->assertStatus($nonRootStatusCode);
})->with('environmentProvider');

/**
 * @return <environment, root expected status code, non root expected status code>
 */
dataset('environmentProvider', function () {
    return [
        'Staging' => ['staging', 403, 403],
        'Production' => ['production', 403, 403],
        'Local' => ['local', 302, 200],
        'Testing' => ['testing', 403, 403],
    ];
});
