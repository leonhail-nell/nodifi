<?php

declare(strict_types=1);

namespace App\Lenders\Credentials\PasswordDigest;

readonly class Packed
{
    public string $nonce;

    public string $timestamp;

    public string $password;

    public function __construct(
        string $nonce,
        string $timestamp,
        string $password,
    ) {
        $this->nonce = pack('Z*', $nonce);
        $this->timestamp = pack('a*', $timestamp);
        $this->password = pack('a*', $password);
    }
}
