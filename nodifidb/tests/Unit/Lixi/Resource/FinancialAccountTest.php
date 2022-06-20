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
        ?string $expected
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
        $this->assertNull((new FinancialAccount([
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
        yield 'Cash flow it' => ['Other', 'Cash flow it', null];
        yield 'Commonwealth Bank' => ['Commonwealth Bank', null, 'Commonwealth Bank'];
        yield 'Latitude' => ['Other', 'Latitude', null];
        yield 'Macquarie' => ['Macquarie', null, 'Macquarie'];
        yield 'Money Place' => ['Other', 'Money Place', null];
        yield 'Moula' => ['Other', 'Moula', null];
        yield 'NAB' => ['NAB', null, 'NAB'];
        yield 'Now Finance' => ['Other', 'Now Finance', null];
        yield 'Pepper' => ['Pepper', null, 'Pepper'];
        yield 'Plenti' => ['Other', 'Plenti', null];
        yield 'Prospa' => ['Other', 'Prospa', null];
        yield 'Shift' => ['Other', 'Shift', null];
        yield 'Spotcap' => ['Other', 'Spotcap', null];
        yield 'Westpac Bank' => ['Westpac Bank', null, 'Westpac Bank'];
        yield 'Wisr' => ['Other', 'Wisr', null];
    }
}
