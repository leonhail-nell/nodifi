<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Rules\Acn;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

class AcnTest extends TenantedTestCase
{
    public static function acnProvider(): array
    {
        return [
            'Too short' => ['123', false],
            'Too Long' => ['12345678911111', false],
            '11 Digits' => ['12345678911', false],
            'Has space' => ['661 66 36 81', true],
            'Has dash' => ['661-66-3681', true],
            'null' => [null, true],
            'Valid' => ['105230019', true],
        ];
    }

    /**
     * @link https://asic.gov.au/for-business/registering-a-company/steps-to-register-a-company/australian-company-numbers/australian-company-number-digit-check/#:~:text=The%20Australian%20Company%20Number%20(ACN,block%20separated%20by%20a%20blank.
     */
    public static function validAcnProvider(): array
    {
        return [
            'Valid 1' => ['000 000 019'],
            'Valid 2' => ['000 250 000'],
            'Valid 3' => ['000 500 005'],
            'Valid 4' => ['000 750 005'],
            'Valid 5' => ['001 000 004'],
            'Valid 6' => ['001 250 004'],
            'Valid 7' => ['001 500 009'],
            'Valid 8' => ['001 749 999'],
            'Valid 9' => ['001 999 999'],
            'Valid 10' => ['002 249 998'],
        ];
    }

    #[DataProvider('acnProvider')]
    #[Test]
    public function it_requires_a_valid_acn_number(?string $acn, bool $passes): void
    {
        $this->assertSame(
            $passes,
            Validator::make(['acn' => $acn], ['acn' => new Acn()])->passes()
        );
    }

    #[DataProvider('validAcnProvider')]
    #[Test]
    public function it_validates_acn_number(string $acn): void
    {
        $this->assertTrue(Validator::make(compact('acn'), ['acn' => new Acn()])->passes());
    }
}
