<?php

namespace Tests\Unit\Fields\Application;

use App\DataTransferObjects\Lender\Application as LenderApplication;
use App\Models\Application\Application;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class MoneyPlaceLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $application = Application::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->make([
            'lender' => [
                'moneyPlace' => [
                    'bankStatementsDocId' => '1111111',
                ],
            ],
        ]);

        $this->assertSame('1111111', $application->lender->moneyPlace->bankStatementsDocId);

        $this->assertMatchesJsonSnapshot($application->lender->moneyPlace->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $application = Application::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'bankStatementsDocId' => '1111111',
                ],
            ],
        ]);

        $application->lender->moneyPlace->bankStatementsDocId = '22222222';

        $this->assertSame('22222222', $application->lender->moneyPlace->bankStatementsDocId);

        $application->save();

        $this->assertSame('22222222', $application->fresh()->lender->moneyPlace->bankStatementsDocId);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $application = Application::factory()->make([
            'lender' => [
                'moneyPlace' => [
                    'bankStatementsDocId' => '1111111',
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderApplication::class, $application->lender);

        $application->lender->moneyPlace->bankStatementsDocId = null;

        $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);

        $application->save();

        $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $application = Application::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'bankStatementsDocId' => '1111111',
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderApplication::class, $application->lender);

        $application->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderApplication::class, $application->lender);
        $this->assertNull($application->lender->moneyPlace->bankStatementsDocId);
    }
}
