<?php

namespace Tests\Feature;

use App\Nodifi\Encryption\Encrypter;
use App\Tenant;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter as IlluminateEncrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class TenantEncrypterTest extends TestCase
{
    use CreatesTenants;
    use RefreshDatabase;

    /** @test */
    public function it_can_resolve_a_tenant_encrypter_with_base64_tenant_key(): void
    {
        $tenant = $this->createTenant(domain: 'encryption.testing.localhost');

        $this->assertNotNull($tenant->tenant_key);

        $tenant->run(function () {
            $this->assertInstanceOf(IlluminateEncrypter::class, App::make(Encrypter::class));

            $input = 'string to encrypt';
            $encrypted = App::make(Encrypter::class)->encrypt($input);

            $this->assertNotSame($encrypted, $input);
            $this->assertSame($input, App::make(Encrypter::class)->decrypt($encrypted));
        });
    }

    /** @test */
    public function it_can_resolve_a_tenant_encrypter_with_string_tenant_key(): void
    {
        $tenant = tap($this->createTenant(domain: 'encryption.testing.localhost'), function (Tenant $tenant) {
            $tenant->update([
                'tenant_key' => Str::random(32),
            ]);
        });

        $this->assertNotNull($tenant->tenant_key);

        $tenant->run(function ($tenant) {
            $this->assertInstanceOf(IlluminateEncrypter::class, App::make(Encrypter::class));

            $input = 'string to encrypt';
            $encrypted = App::make(Encrypter::class)->encrypt($input);

            $this->assertNotSame($encrypted, $input);
            $this->assertSame($input, App::make(Encrypter::class)->decrypt($encrypted));
        });
    }

    /** @test */
    public function it_throws_an_exception_when_tenant_key_is_null(): void
    {
        $this->expectException(RuntimeException::class);

        tap($this->createTenant(domain: 'encryption.testing.localhost'), function (Tenant $tenant) {
            $tenant->tenant_key = null;
        })->run(fn () => App::make(Encrypter::class));
    }

    /** @test */
    public function it_throws_an_exception_when_tenant_key_does_not_exist(): void
    {
        $this->expectException(RuntimeException::class);

        tap($this->createTenant(domain: 'encryption.testing.localhost'), function (Tenant $tenant) {
            unset($tenant->tenant_key);
        })->run(fn () => App::make(Encrypter::class));
    }

    /** @test */
    public function it_encrypts_a_string_using_the_tenant_key(): void
    {
        $this->createTenant()->run(function () {
            $input = 'string to encrypt';
            $encrypted = App::make(Encrypter::class)->encrypt($input);

            $this->assertNotSame($encrypted, $input);
            $this->assertSame(App::make(Encrypter::class)->decrypt($encrypted), $input);
        });
    }

    /** @test */
    public function the_app_cannot_decrypt_something_encrypted_by_a_tenant(): void
    {
        $encrypted = $this->createTenant()->run(function () {
            $input = 'no cross-key leakage';

            return App::make(Encrypter::class)->encrypt($input);
        });

        $this->expectException(DecryptException::class);

        Crypt::decrypt($encrypted);
    }

    /** @test */
    public function a_tenant_cannot_decrypt_something_encrypted_by_the_app(): void
    {
        $input = 'still no cross-key leakage';
        $encrypted = Crypt::encrypt($input);

        $this->createTenant()->run(function () use ($encrypted) {
            $this->expectException(DecryptException::class);

            App::make(Encrypter::class)->decrypt($encrypted);
        });
    }

    /** @test */
    public function a_tenant_cannot_decrypt_something_encrypted_by_another_tenant(): void
    {
        $input = 'no cross-tenant leakage';

        $encrypted = $this
            ->createTenant([
                'id' => 'sometestingtenant',
            ], domain: 'some.testing.localhost')
            ->run(fn () => App::make(Encrypter::class)->encrypt($input));

        $this->expectException(DecryptException::class);

        $this
            ->createTenant([
                'id' => 'anothertestingtenant',
            ], domain: 'another.testing.localhost')
            ->run(fn () => App::make(Encrypter::class)->decrypt($encrypted));
    }
}
