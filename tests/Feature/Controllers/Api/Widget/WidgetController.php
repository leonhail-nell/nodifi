<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

use App\Models\Application\Group;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

abstract class WidgetController extends TenantedTestCase
{
    protected string $routeName = '';

    protected string $route = '';

    protected static array $params = [];

    protected int $statusCode = Response::HTTP_OK;

    #[Test]
    public function it_allows_valid_secret(): void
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

    #[Test]
    public function it_disallows_incomplete_secret(): void
    {
        $secret = $this->resolveSecret(tenant()->id);

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$secret,
        ])->assertBadRequest();
    }

    #[Test]
    public function it_disallows_no_secret_with_incorrect_header(): void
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

    #[Test]
    public function it_allows_admins_to_access_all_groups(): void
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

    #[Test]
    public function it_allows_group_app_managers_to_access_groups(): void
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

    #[Test]
    public function it_disallows_users_to_access_unauthorized_groups(): void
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

    #[Test]
    public function it_disallows_missing_tenant(): void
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

    #[Test]
    public function it_disallows_missing_group(): void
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

    #[Test]
    public function it_disallows_non_numeric_group_id(): void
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

    #[Test]
    public function it_disallows_missing_user(): void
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

    #[Test]
    public function it_disallows_non_numeric_user_id(): void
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

    #[Test]
    public function it_disallows_invalid_encrypted_secret(): void
    {
        $this->postJson($this->route, [], [
            'Authorization' => 'Bearer aksljfdhg',
        ])->assertUnauthorized();
    }

    protected function beforeInitialisingUniversalTenant(): void
    {
        // Get the global route URL before we go into tenant-land.
        $this->route = route($this->routeName);
    }

    protected function resolveSecret(string|int ...$ids): string
    {
        return Crypt::encryptString(implode('.', $ids));
    }
}
