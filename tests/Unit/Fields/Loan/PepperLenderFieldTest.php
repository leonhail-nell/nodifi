<?php

namespace Tests\Unit\Fields\Loan;

use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use App\Models\Application\Loan;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class PepperLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $loan = Loan::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($loan->lender->pepper->applicationType);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $loan = Loan::factory()->make([
            'lender' => [
                'pepper' => [
                    'applicationType' => ApplicationType::fullDoc(),
                ],
            ],
        ]);

        EnumAssertions::assertSameEnum(ApplicationType::fullDoc(), $loan->lender->pepper->applicationType);

        $this->assertMatchesJsonSnapshot($loan->lender->pepper->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $loan = Loan::factory()->create([
            'lender' => [
                'pepper' => [
                    'applicationType' => ApplicationType::fullDoc(),
                ],
            ],
        ]);

        $loan->lender->pepper->applicationType = ApplicationType::fastTrack();

        EnumAssertions::assertSameEnum(ApplicationType::fastTrack(), $loan->lender->pepper->applicationType);

        $loan->save();

        tap($loan->fresh(), function (Loan $loan) {
            EnumAssertions::assertSameEnum(ApplicationType::fastTrack(), $loan->lender->pepper->applicationType);
        });
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $loan = Loan::factory()->create([
            'lender' => [
                'pepper' => [
                    'applicationType' => ApplicationType::fullDoc(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);

        EnumAssertions::assertSameEnum(ApplicationType::fullDoc(), $loan->lender->pepper->applicationType);

        $loan->lender->pepper->applicationType = null;

        $this->assertNull($loan->lender->pepper->applicationType);

        $loan->save();

        $this->assertNull($loan->lender->pepper->applicationType);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $loan = Loan::factory()->create([
            'lender' => [
                'pepper' => [
                    'applicationType' => ApplicationType::fullDoc(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);

        $loan->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderLoan::class, $loan->lender);
        $this->assertNull($loan->lender->pepper->applicationType);
    }
}
