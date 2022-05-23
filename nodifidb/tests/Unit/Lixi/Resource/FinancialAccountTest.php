<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use Illuminate\Foundation\Testing\Assert;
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

    /** @test */
    public function it_handles_no_financial_institution_set()
    {
        $this->assertNull((new FinancialAccount)->financialInstitutionName());
    }

    /** @test */
    public function it_handles_other_financial_institution()
    {
        $this->assertSame("Davey Jones' Locker", (new FinancialAccount([
            '@FinancialInstitution' => 'Other',
            '@OtherFIName' => "Davey Jones' Locker",
        ]))->financialInstitutionName());
    }

    /** @test */
    public function it_handles_other_financial_institution_not_set()
    {
        $this->assertNull((new FinancialAccount([
            '@FinancialInstitution' => 'Other',
            '@OtherFIName' => '',
        ]))->financialInstitutionName());
    }

    /** @test */
    public function it_sets_bank_account_details_when_set()
    {
        Assert::assertArraySubset([
            'bank_account_name' => 'Testing',
            'bank_account_number' => '123987',
            'bsb_number' => '654123',
        ], (new FinancialAccount([
            '@AccountName' => 'Testing',
            '@AccountNumber' => '123987',
            '@BSB' => '654123',
        ]))->toNodifi());
    }

    /** @test */
    public function it_handles_bank_account_not_set()
    {
        Assert::assertArraySubset([
            'bank_account_name' => '',
            'bank_account_number' => '',
            'bsb_number' => '',
        ], (new FinancialAccount([
            '@AccountName' => null,
            '@AccountNumber' => null,
            '@BSB' => null,
        ]))->toNodifi());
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
