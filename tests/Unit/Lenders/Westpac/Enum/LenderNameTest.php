<?php

namespace Tests\Unit\Lenders\Westpac\Enum;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Enum\Application\LenderName;
use App\Models\Application\Loan;
use Tests\TenantedTestCase;

class LenderNameTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider lenderLoanProvider
     */
    public function it_resolves_lender_name_from_loan(LenderSlug $slug, LenderName $name)
    {
        $loan = Loan::factory()->{$slug->value}()->make();

        $this->assertSame($name, LenderName::fromLoan($loan));
    }

    /** @test */
    public function it_handles_no_lender_selection()
    {
        $loan = Loan::factory()->make([
            'actual_lender_id' => null,
        ]);

        $this->assertNull(LenderName::fromLoan($loan));
    }

    public function lenderLoanProvider(): iterable
    {
        yield 'Capital Finance' => [LenderSlug::Capital, LenderName::CapitalFinance];
        yield 'Westpac' => [LenderSlug::Westpac, LenderName::Westpac];
    }
}
