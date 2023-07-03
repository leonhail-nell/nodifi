<?php

namespace Tests\Unit\Fields\Loan;

use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Models\Application\Loan;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class MoneyPlaceLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $loan = Loan::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($loan->lender->moneyPlace->purpose);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $loan = Loan::factory()->make([
            'lender' => [
                'moneyPlace' => [
                    'purpose' => Purpose::debtConsolidation(),
                    'term' => 3,
                ],
            ],
        ]);

        EnumAssertions::assertSameEnum(Purpose::debtConsolidation(), $loan->lender->moneyPlace->purpose);
        $this->assertSame(3, $loan->lender->moneyPlace->term);

        $this->assertMatchesJsonSnapshot($loan->lender->moneyPlace->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $loan = Loan::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'purpose' => Purpose::debtConsolidation(),
                    'term' => 3,
                ],
            ],
        ]);

        $loan->lender->moneyPlace->purpose = Purpose::wedding();
        $loan->lender->moneyPlace->term = 5;

        $loan->save();

        EnumAssertions::assertSameEnum(Purpose::wedding(), $loan->lender->moneyPlace->purpose);
        $this->assertSame(5, $loan->lender->moneyPlace->term);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $loan = Loan::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'purpose' => Purpose::debtConsolidation(),
                    'term' => 3,
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);

        EnumAssertions::assertSameEnum(Purpose::debtConsolidation(), $loan->lender->moneyPlace->purpose);
        $this->assertSame(3, $loan->lender->moneyPlace->term);

        $loan->lender->moneyPlace->purpose = null;
        $loan->lender->moneyPlace->term = null;

        $this->assertNull($loan->lender->moneyPlace->purpose);
        $this->assertNull($loan->lender->moneyPlace->term);

        $loan->save();

        $this->assertNull($loan->lender->moneyPlace->purpose);
        $this->assertNull($loan->lender->moneyPlace->term);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $loan = Loan::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'purpose' => Purpose::debtConsolidation(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);

        $loan->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);
        $this->assertNull($loan->lender->moneyPlace->purpose);
        $this->assertNull($loan->lender->moneyPlace->term);
    }
}
