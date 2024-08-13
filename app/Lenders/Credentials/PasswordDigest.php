<?php

declare(strict_types=1);

namespace App\Lenders\Credentials;

use App\Lenders\Credentials\PasswordDigest\Packed;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Random\Engine\Secure;

/**
 * @link https://github.com/WsdlToPhp/WsSecurity I took what I needed from here and got out as fast as I could - MD
 * @link https://www.oasis-open.org/committees/download.php/16782/wss-v1.1-spec-os-UsernameTokenProfile.pdf
 */
final readonly class PasswordDigest
{
    public string $nonce;

    public Packed $packed;

    public string $password;

    public string $timestamp;

    public string $token;

    public function __construct(
        public string $username,
        string $password,
        ?callable $generator = null,
    ) {
        $this->nonce = $generator ? $generator() : (new Secure())->generate();
        $this->timestamp = $this->generateCreatedTimestamp();
        $this->token = sprintf('UsernameToken-%s', Str::ulid()->toBase32());

        $this->packed = $this->packElements($password);
        $this->password = $this->generateDigest();
    }

    protected function generateDigest(): string
    {
        return base64_encode(pack('H*', sha1(vsprintf('%s%s%s', [
            $this->packed->nonce,
            $this->packed->timestamp,
            $this->packed->password,
        ]))));
    }

    protected function generateCreatedTimestamp(): string
    {
        $now = Date::now()->tz('UTC');

        return vsprintf('%s.%sZ', [
            $now->format('Y-m-d\TH:i:s'),
            substr($now->format('u'), 0, 3),
        ]);
    }

    protected function packElements(string $password): Packed
    {
        return new Packed(
            nonce: $this->nonce,
            timestamp: $this->timestamp,
            password: $password
        );
    }
}
