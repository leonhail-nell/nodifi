<?php

declare(strict_types=1);

use App\Lenders\Credentials\PasswordDigest\Packed;
use Tests\TestCase;

uses(TestCase::class);

it('packs input tokens', function () {
    $packed = new Packed('ABC123DEF456', '2023-06-28T17:08:00.123Z', 'password');

    expect($packed->nonce)->toBe(pack('Z*', 'ABC123DEF456'));
    expect($packed->timestamp)->toBe(pack('a*', '2023-06-28T17:08:00.123Z'));
    expect($packed->password)->toBe(pack('a*', 'password'));
});
