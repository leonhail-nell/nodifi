<?php

declare(strict_types=1);

use App\Lenders\Credentials\PasswordDigest;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(fn () => test()->freezeTime());

it('generates digest timestamp', function () {
    test()->travelTo('2023-06-28 14:45:00.123456 UTC');

    $digest = new PasswordDigest('username', 'password');

    expect($digest->timestamp)->toBe('2023-06-28T14:45:00.123Z');
});

it('generates packed values', function () {
    test()->travelTo('2023-06-28 14:45:00.123456 UTC');

    $digest = new PasswordDigest('username', 'password', fn () => 'A1B2C3D4E5F6');

    expect(unpack('Z*', $digest->packed->nonce)[1])->toBe($digest->nonce);
    expect($digest->packed->timestamp)->toBe(pack('a*', '2023-06-28T14:45:00.123Z'));
    expect($digest->packed->password)->toBe(pack('a*', 'password'));
    expect($digest->token)->toMatch('/UsernameToken-[A-Z0-9]{26}/');
});

it('can specify the nonce generator', function () {
    $digest = new PasswordDigest('username', 'password', fn () => 'ABC123DEF456');

    expect($digest->nonce)->toBe('ABC123DEF456');
});

it('generates password digest', function () {
    test()->travelTo('2023-06-28 14:45:00.123456 UTC');

    $digest = new PasswordDigest('username', 'password', fn () => 'A1B2C3D4E5F6');

    expect(unpack('H*', base64_decode($digest->password))[1])->toBe('7d7b49d776d54434e4dcb2247282cb52ccf2f2e6');
});
