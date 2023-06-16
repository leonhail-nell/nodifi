<?php

namespace Tests\Unit\Fields\Loan;

use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use App\Models\Application\Loan;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class Money3LenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $loan = Loan::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($loan->lender->money3->loanType);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $loan = Loan::factory()->make([
            'lender' => [
                'money3' => [
                    'loanType' => LoanType::carPurchase(),
                ],
            ],
        ]);

        EnumAssertions::assertSameEnum(LoanType::carPurchase(), $loan->lender->money3->loanType);

        $this->assertMatchesJsonSnapshot($loan->lender->money3->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $loan = Loan::factory()->create([
            'lender' => [
                'money3' => [
                    'loanType' => LoanType::carPurchase(),
                ],
            ],
        ]);

        $loan->lender->money3->loanType = LoanType::boatPurchase();

        EnumAssertions::assertSameEnum(LoanType::boatPurchase(), $loan->lender->money3->loanType);

        $loan->save();

        tap($loan->fresh(), function (Loan $loan) {
            EnumAssertions::assertSameEnum(LoanType::boatPurchase(), $loan->lender->money3->loanType);
        });
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $loan = Loan::factory()->create([
            'lender' => [
                'money3' => [
                    'loanType' => LoanType::carPurchase(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);

        EnumAssertions::assertSameEnum(LoanType::carPurchase(), $loan->lender->money3->loanType);

        $loan->lender->money3->loanType = null;

        $this->assertNull($loan->lender->money3->loanType);

        $loan->save();

        $this->assertNull($loan->lender->money3->loanType);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $loan = Loan::factory()->create([
            'lender' => [
                'money3' => [
                    'loanType' => LoanType::carPurchase(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);

        $loan->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);
        $this->assertNull($loan->lender->money3->loanType);
    }
}
