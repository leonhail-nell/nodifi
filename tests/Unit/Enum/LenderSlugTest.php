<?php

declare(strict_types=1);

namespace Tests\Unit\Enum;

use App\Enums\LenderSlug;
use App\Models\Application\Lender;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TenantedTestCase;

class LenderSlugTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_a_lender(): void
    {
        $this->assertInstanceOf(
            Lender::class,
            LenderSlug::Westpac->toApplicationLender()
        );
    }

    /** @test */
    public function it_explodes_when_lenders_mismatch(): void
    {
        Schema::disableForeignKeyConstraints();
        LenderSlug::AFS->toApplicationLender()->delete();
        Schema::enableForeignKeyConstraints();

        $this->expectException(RuntimeException::class);

        LenderSlug::AFS->toApplicationLender();
    }
}
