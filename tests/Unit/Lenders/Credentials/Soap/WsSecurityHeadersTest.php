<?php

declare(strict_types=1);

use App\Lenders\Credentials\PasswordDigest;
use App\Lenders\Credentials\Soap\WsSecurityHeaders;
use Illuminate\Support\Arr;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->travelTo('2023-06-28 15:27:00.123456 UTC');
});

it('generates ws security headers', function () {
    $headers = new WsSecurityHeaders(
        $digest = new PasswordDigest('username', 'password', fn () => 'ABC123DEF456'),
    );

    assertValidHeaders($digest, $headers);
});

it('generates headers from key and secret', function () {
    $headers = WsSecurityHeaders::fromCredentials('username', 'password', fn () => 'ABC123DEF456');

    assertValidHeaders($headers->digest, $headers);
});

function assertValidHeaders(PasswordDigest $digest, WsSecurityHeaders $headers): void
{
    $headers = $headers->toArray();

    expect(Arr::get($headers, 'wsse:Security.wsse:UsernameToken._attributes.wsu:Id'))->toBe($digest->token);
    expect(Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsse:Username'))->toBe('username');
    expect(Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsse:Password._value'))->toBe($digest->password);
    expect(Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsse:Nonce._value'))->toBe(base64_encode($digest->packed->nonce));
    expect(Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsu:Created'))->toBe('2023-06-28T15:27:00.123Z');

    expect(Arr::except($headers, [
        // The token is randomised on each instantiation
        'wsse:Security.wsse:UsernameToken._attributes.wsu:Id',
    ]))->toMatchSnapshot();
}
