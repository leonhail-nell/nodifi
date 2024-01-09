<?php

declare(strict_types=1);

use App\Nodifi\Encryption\Encrypter;
use App\Tenant;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter as IlluminateEncrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

uses(TestCase::class, CreatesTenants::class, RefreshDatabase::class)
    ->group('Central');

it('can resolve a tenant encrypter with base64 tenant key', function () {
    $tenant = $this->createTenant(domain: 'encryption.testing.localhost');

    $this->assertNotNull($tenant->tenant_key);

    $tenant->run(function () {
        $this->assertInstanceOf(IlluminateEncrypter::class, App::make(Encrypter::class));

        $input = 'string to encrypt';
        $encrypted = App::make(Encrypter::class)->encrypt($input);

        $this->assertNotSame($encrypted, $input);
        $this->assertSame($input, App::make(Encrypter::class)->decrypt($encrypted));
    });
});

it('can resolve a tenant encrypter with string tenant key', function () {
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
});

it('throws an exception when tenant key is null', function () {
    $this->expectException(RuntimeException::class);

    tap($this->createTenant(domain: 'encryption.testing.localhost'), function (Tenant $tenant) {
        $tenant->tenant_key = null;
    })->run(fn () => App::make(Encrypter::class));
});

it('throws an exception when tenant key does not exist', function () {
    $this->expectException(RuntimeException::class);

    tap($this->createTenant(domain: 'encryption.testing.localhost'), function (Tenant $tenant) {
        unset($tenant->tenant_key);
    })->run(fn () => App::make(Encrypter::class));
});

it('encrypts a string using the tenant key', function () {
    $this->createTenant()->run(function () {
        $input = 'string to encrypt';
        $encrypted = App::make(Encrypter::class)->encrypt($input);

        $this->assertNotSame($encrypted, $input);
        $this->assertSame(App::make(Encrypter::class)->decrypt($encrypted), $input);
    });
});

test('the app cannot decrypt something encrypted by a tenant', function () {
    $encrypted = $this->createTenant()->run(function () {
        $input = 'no cross-key leakage';

        return App::make(Encrypter::class)->encrypt($input);
    });

    $this->expectException(DecryptException::class);

    Crypt::decrypt($encrypted);
});

test('a tenant cannot decrypt something encrypted by the app', function () {
    $input = 'still no cross-key leakage';
    $encrypted = Crypt::encrypt($input);

    $this->createTenant()->run(function () use ($encrypted) {
        $this->expectException(DecryptException::class);

        App::make(Encrypter::class)->decrypt($encrypted);
    });
});

test('a tenant cannot decrypt something encrypted by another tenant', function () {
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
});
