<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

readonly class Aggregator
{
    public function __construct(
        public string $name,
        public string $acl,
        public string $abn
    ) {
    }

    public static function lmg(): self
    {
        return new static(
            name: 'LMG Aggregation Lenders Pty Ltd',
            acl: '391237',
            abn: '29646269838',
        );
    }

    public static function nodifi(): self
    {
        return new static(
            name: 'Nodifi Pty Ltd',
            acl: '518444',
            abn: '19 619 419 028'
        );
    }
}
