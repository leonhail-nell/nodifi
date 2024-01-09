<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

use App\Models\Application\Group;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Tests\TenantedTestCase;

abstract class WidgetController extends TenantedTestCase
{
    protected string $routeName = '';

    protected string $route = '';

    protected static array $params = [];

    protected int $statusCode = Response::HTTP_OK;

    protected function beforeInitialisingUniversalTenant(): void
    {
        // Get the global route URL before we go into tenant-land.
        $this->route = route($this->routeName);
    }

    /** @test */
    public function it_allows_valid_secret()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            $this->resolveActor('admin')->groups->first()->id,
            $this->resolveActor('admin')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertStatus($this->statusCode);
    }

    /** @test */
    public function it_disallows_incomplete_secret()
    {
        $secret = $this->resolveSecret(tenant()->id);

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertBadRequest();
    }

    /** @test */
    public function it_disallows_no_secret_with_incorrect_header()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            $this->resolveActor('admin')->groups->first()->id,
            $this->resolveActor('admin')->id
        );

        $this->postJson($this->route, static::$params, [
            'not-the-header' => $secret,
        ])->assertUnauthorized();
    }

    /** @test */
    public function it_allows_admins_to_access_all_groups()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            Group::factory()->create()->id,
            $this->resolveActor('admin')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertStatus($this->statusCode);
    }

    /** @test */
    public function it_allows_group_app_managers_to_access_groups()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            Group::factory()->create()->id,
            $this->resolveActor('group_app_manager')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertStatus($this->statusCode);
    }

    /** @test */
    public function it_disallows_users_to_access_unauthorized_groups()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            Group::factory()->create()->id,
            $this->resolveActor('user')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertUnauthorized();
    }

    /** @test */
    public function it_disallows_missing_tenant()
    {
        $secret = $this->resolveSecret(
            'not-a-uuid',
            $this->resolveActor('admin')->groups->first()->id,
            $this->resolveActor('admin')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertNotFound();
    }

    /** @test */
    public function it_disallows_missing_group()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            999,
            $this->resolveActor('admin')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertNotFound();
    }

    /** @test */
    public function it_disallows_non_numeric_group_id()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            'foo',
            $this->resolveActor('admin')->id
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertNotFound();
    }

    /** @test */
    public function it_disallows_missing_user()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            $this->resolveActor('admin')->groups->first()->id,
            999
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertNotFound();
    }

    /** @test */
    public function it_disallows_non_numeric_user_id()
    {
        $secret = $this->resolveSecret(
            tenant()->id,
            $this->resolveActor('admin')->groups->first()->id,
            'bar'
        );

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertNotFound();
    }

    /** @test */
    public function it_disallows_invalid_encrypted_secret()
    {
        $this->postJson($this->route, [], [
            'Authorization' => 'Bearer aksljfdhg',
        ])->assertUnauthorized();
    }

    protected function resolveSecret(string|int ...$ids): string
    {
        return Crypt::encryptString(implode('.', $ids));
    }
}
