<?php

namespace Tests\Feature;

use App\Nodifi\Encryption\Encrypter;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter as IlluminateEncrypter;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;
use Stancl\Tenancy\Tenant;
use Tests\TenantedTestCase;

class TenantEncrypterTest extends TenantedTestCase
{
    /** @test */
    public function it_can_resolve_a_tenant_encrypter_with_base64_tenant_key()
    {
        config(['tenancy.create_database' => true]);

        $tenant = Tenant::create('encryption.testing.localhost');

        $this->assertNotNull($tenant->tenant_key);

        $this->assertInstanceOf(IlluminateEncrypter::class, App::make(Encrypter::class));

        $input = 'string to encrypt';
        $encrypted = App::make(Encrypter::class)->encrypt($input);

        $this->assertNotSame($encrypted, $input);
        $this->assertSame($input, App::make(Encrypter::class)->decrypt($encrypted));
    }

    /** @test */
    public function it_can_resolve_a_tenant_encrypter_with_string_tenant_key()
    {
        config(['tenancy.create_database' => true]);

        $tenant = tap(Tenant::create('encryption.testing.localhost'), function (Tenant $tenant) {
            $tenant->tenant_key = Str::random(32);
            $tenant->save();
        });

        $this->assertNotNull($tenant->tenant_key);

        $this->assertInstanceOf(IlluminateEncrypter::class, App::make(Encrypter::class));

        $input = 'string to encrypt';
        $encrypted = App::make(Encrypter::class)->encrypt($input);

        $this->assertNotSame($encrypted, $input);
        $this->assertSame($input, App::make(Encrypter::class)->decrypt($encrypted));
    }

    /** @test */
    public function it_throws_an_exception_when_tenant_key_is_null()
    {
        config(['tenancy.create_database' => true]);

        $this->expectException(RuntimeException::class);

        tap(Tenant::create('encryption.testing.localhost'), function (Tenant $tenant) {
            $tenant->tenant_key = null;
            $tenant->save();
        })->run(fn () => App::make(Encrypter::class));
    }

    /** @test */
    public function it_throws_an_exception_when_tenant_key_does_not_exist()
    {
        config(['tenancy.create_database' => true]);

        $this->expectException(RuntimeException::class);

        tap(Tenant::create('encryption.testing.localhost'), function (Tenant $tenant) {
            $tenant->data = Arr::except($tenant->data, ['tenant_key']);
            $tenant->save();
        })->run(fn () => App::make(Encrypter::class));
    }

    /** @test */
    public function it_encrypts_a_string_using_the_tenant_key()
    {
        $input = 'string to encrypt';
        $encrypted = App::make(Encrypter::class)->encrypt($input);

        $this->assertNotSame($encrypted, $input);
        $this->assertSame(App::make(Encrypter::class)->decrypt($encrypted), $input);
    }

    /** @test */
    public function the_app_cannot_decrypt_something_encrypted_by_a_tenant()
    {
        $input = 'no cross-key leakage';
        $encrypted = App::make(Encrypter::class)->encrypt($input);

        $this->expectException(DecryptException::class);

        Crypt::decrypt($encrypted);
    }

    /** @test */
    public function a_tenant_cannot_decrypt_something_encrypted_by_the_app()
    {
        $input = 'still no cross-key leakage';
        $encrypted = Crypt::encrypt($input);

        $this->expectException(DecryptException::class);

        App::make(Encrypter::class)->decrypt($encrypted);
    }

    /** @test */
    public function a_tenant_cannot_decrypt_something_encrypted_by_another_tenant()
    {
        config(['tenancy.create_database' => true]);

        $input = 'no cross-tenant leakage';

        $encrypted = tenancy()->findByDomain('nodifi.testing.localhost')->run(function () use ($input) {
            return App::make(Encrypter::class)->encrypt($input);
        });

        $this->expectException(DecryptException::class);

        Tenant::create('another.testing.localhost')->run(function () use ($encrypted) {
            App::make(Encrypter::class)->decrypt($encrypted);
        });
    }
}
