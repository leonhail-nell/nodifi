<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use PHPUnit\Framework\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class FinancialAccountTest extends TestCase
{
    /**
     * @test
     * @dataProvider accountNumberProvider
     */
    public function it_maps_the_financial_institution_name(
        string $financialInstitution,
        ?string $financialInstitutionOther,
        string $expected
    ) {
        $this->assertSame($expected, (new FinancialAccount([
            '@FinancialInstitution' => $financialInstitution,
            '@OtherFIName' => $financialInstitutionOther,
        ]))->financialInstitutionName());
    }

    public function accountNumberProvider(): iterable
    {
        yield 'ANZ' => ['ANZ Bank', null, 'ANZ Bank'];
        yield 'Cash flow it' => ['Other', 'Cash flow it', 'Cash flow it'];
        yield 'Commonwealth Bank' => ['Commonwealth Bank', null, 'Commonwealth Bank'];
        yield 'Latitude' => ['Other', 'Latitude', 'Latitude'];
        yield 'Macquarie' => ['Macquarie', null, 'Macquarie'];
        yield 'Money Place' => ['Other', 'Money Place', 'Money Place'];
        yield 'Moula' => ['Other', 'Moula', 'Moula'];
        yield 'NAB' => ['NAB', null, 'NAB'];
        yield 'Now Finance' => ['Other', 'Now Finance', 'Now Finance'];
        yield 'Pepper' => ['Pepper', null, 'Pepper'];
        yield 'Plenti' => ['Other', 'Plenti', 'Plenti'];
        yield 'Prospa' => ['Other', 'Prospa', 'Prospa'];
        yield 'Shift' => ['Other', 'Shift', 'Shift'];
        yield 'Spotcap' => ['Other', 'Spotcap', 'Spotcap'];
        yield 'Westpac Bank' => ['Westpac Bank', null, 'Westpac Bank'];
        yield 'Wisr' => ['Other', 'Wisr', 'Wisr'];
    }
}
