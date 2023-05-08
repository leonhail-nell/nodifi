<?php

namespace Tests\Feature;

use Tests\TenantedTestCase;

class TenantApiDocsTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider environmentProvider
     */
    public function should_forbid_access_to_api_root_docs_when_env_is_not_local(string $env, int $statusCode): void
    {
        app()->detectEnvironment(fn () => $env);

        $this->getJson('api/docs/v1')
            ->assertStatus($statusCode);
    }

    /**
     * @test
     *
     * @dataProvider environmentProvider
     */
    public function should_forbid_access_to_api_docs_when_env_is_not_local(string $env, int $rootStatusCode, int $nonRootStatusCode): void
    {
        app()->detectEnvironment(fn () => $env);

        $this->getJson('api/docs/v1/introduction')
            ->assertStatus($nonRootStatusCode);
    }

    /**
     * @return <environment, root expected status code, non root expected status code>
     */
    public function environmentProvider(): array
    {
        return [
            'Staging' => ['staging', 403, 403],
            'Production' => ['production', 403, 403],
            'Local' => ['local', 302, 200],
            'Testing' => ['testing', 403, 403],
        ];
    }
}
