<?php

namespace Tests\Unit\Fields\Income;

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\Money3\Enum\IndustryType;
use App\Lenders\Integrations\Money3\Enum\Occupation;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class Money3LenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $income = Income::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($income->lender->money3->industry);
        $this->assertNull($income->lender->money3->occupation);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        $income = Income::factory()->make([
            'lender' => [
                'money3' => [
                    'industry' => IndustryType::accounting(),
                    'occupation' => Occupation::accountant(),
                ],
            ],
        ]);

        EnumAssertions::assertSameEnum(IndustryType::accounting(), $income->lender->money3->industry);
        EnumAssertions::assertSameEnum(Occupation::accountant(), $income->lender->money3->occupation);

        $this->assertMatchesJsonSnapshot($income->lender->money3->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $income = Income::factory()->create([
            'lender' => [
                'money3' => [
                    'industry' => IndustryType::accounting(),
                    'occupation' => Occupation::accountant(),
                ],
            ],
        ]);

        $income->lender->money3->industry = IndustryType::broadcastingPrintingAndPublishing();
        $income->lender->money3->occupation = Occupation::managingDirector();

        EnumAssertions::assertSameEnum(IndustryType::broadcastingPrintingAndPublishing(), $income->lender->money3->industry);
        EnumAssertions::assertSameEnum(Occupation::managingDirector(), $income->lender->money3->occupation);

        $income->save();

        tap($income->fresh(), function (Income $income) {
            EnumAssertions::assertSameEnum(IndustryType::broadcastingPrintingAndPublishing(), $income->lender->money3->industry);
            EnumAssertions::assertSameEnum(Occupation::managingDirector(), $income->lender->money3->occupation);
        });
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $income = Income::factory()->create([
            'lender' => [
                'money3' => [
                    'industry' => IndustryType::accounting(),
                    'occupation' => Occupation::accountant(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        EnumAssertions::assertSameEnum(IndustryType::accounting(), $income->lender->money3->industry);

        $income->lender->money3->industry = null;

        $this->assertNull($income->lender->money3->industry);

        $income->save();

        $this->assertNull($income->lender->money3->industry);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $income = Income::factory()->create([
            'lender' => [
                'money3' => [
                    'industry' => IndustryType::accounting(),
                    'occupation' => Occupation::accountant(),
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderIncome::class, $income->lender);

        $income->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(Lenderincome::class, $income->lender);
        $this->assertNull($income->lender->money3->industry);
        $this->assertNull($income->lender->money3->occupation);
    }
}
