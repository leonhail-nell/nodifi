<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Rules\Abn;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class AbnTest extends TenantedTestCase
{
    public static function abnProvider(): array
    {
        return [
            'Too short' => ['123', false],
            'Too Long' => ['12345678911111', false],
            '11 Digits' => ['12345678911', true],
            'Has space' => ['85 661 66 36 81', true],
            'Has dash' => ['85-661-66-3681', true],
            'null' => [null, true],
            'Valid' => ['69974629773', true],
        ];
    }

    #[DataProvider('abnProvider')]
    #[Test]
    public function it_requires_a_valid_abn_number(?string $abn, bool $passes): void
    {
        $this->assertSame(
            $passes,
            Validator::make(['abn' => $abn], ['abn' => new Abn()])->passes()
        );
    }
}
