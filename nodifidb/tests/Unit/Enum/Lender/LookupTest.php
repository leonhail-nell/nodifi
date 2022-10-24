<?php

namespace Tests\Unit\Enum\Lender;

use Illuminate\Support\Str;
use Tests\TestCase;

abstract class LookupTest extends TestCase
{
    protected function lookup(string $key): array
    {
        $lender = Str::before(class_basename(static::class), 'LookupTest');

        return array_filter(
            data_get(require resource_path("files/lookup/lenders/{$lender}/enum.php"), $key)
        );
    }
}
