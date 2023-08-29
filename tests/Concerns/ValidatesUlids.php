<?php

namespace Tests\Concerns;

use Symfony\Component\Uid\Ulid;

trait ValidatesUlids
{
    public function isValidUlid(string $ulid): bool
    {
        if (strlen($ulid) === 22) {
            $ulid = Ulid::fromBase58($ulid);
        }

        if (strlen($ulid) === 26) {
            $ulid = Ulid::fromBase32($ulid);
        }

        return Ulid::isValid($ulid);
    }

    public function assertValidUlid(string $ulid): void
    {
        $this->assertTrue($this->isValidUlid($ulid));
    }
}
