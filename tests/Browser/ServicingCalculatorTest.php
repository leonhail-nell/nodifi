<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Models\Central\HemFamilySituation;
use App\Models\Central\HemLenderFamilySituation;
use App\Models\Central\HemLenderScaleCriteria;
use App\Models\Central\HemScaleCategory;
use App\Models\Central\HemServiceability;
use App\Models\Central\Lender;
use Database\Seeders\HemsLendersSeeder;
use Database\Seeders\HemsTableSeeder;
use Laravel\Dusk\Browser;
use Tests\Browser\Pages\ServicingCalculatorPage;
use Tests\TenantedDuskTestCase;

/**
 * @group Browser
 */
class ServicingCalculatorTest extends TenantedDuskTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpServiceabilityTables();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->tearDownServiceabilityTables();
    }

    /**
     * @test
     */
    public function it_visits_the_servicing_calculator_page_and_calculates_with_debounce(): void
    {
        $this->browse(function (Browser $browser) {
            $browser
                ->loginAs($this->resolveActor('user'))
                ->visit(new ServicingCalculatorPage)
                ->assertSee('Consumer Servicing Calculator')
                ->assertPresent('.p-datatable-emptymessage')
                ->click('@applicantsField')
                ->click('@relationshipStatusField')
                ->type('@dependantCountField', 1)
                ->click('@residentialStatusField')
                ->waitForText('Living With Parents')
                ->click('@residentialStatusFieldOption2')
                ->click('@stateField')
                ->waitForText('NSW')
                ->click('@stateFieldOption2')
                ->type('@netMonthlyTotalIncomePrimaryApplicantField', 10000)
                ->type('@netMonthlyTotalIncomeSecondaryApplicantField', 10000)
                ->type('@accommodationExpenseField', 200)
                ->type('@creditCardLimitField', 100000)
                ->type('@generalLivingDeclaredField', 500)
                ->type('@newCommitmentMonthlyPaymentField', 500)
                ->type('@otherLiabilityExpensesField', 500)
                ->pause(2000)
                ->waitForText('Passed')
                ->assertNotPresent('.p-datatable-emptymessage')
                ->assertDontSee('0 Results')
                ->type('@newCommitmentMonthlyPaymentField', 20000)
                ->type('@generalLivingDeclaredField', 5000)
                ->click('@otherLiabilityExpensesField')
                ->pause(2000)
                ->waitForText('Warning');
        });
    }

    private function setUpServiceabilityTables()
    {
        foreach ([
            HemsLendersSeeder::class,
            HemsTableSeeder::class,
        ] as $seeder) {
            $this->artisan('db:seed', [
                '--database=central',
                '--class' => $seeder,
            ]);
        }
    }

    private function tearDownServiceabilityTables()
    {
        HemServiceability::query()->delete();
        HemLenderFamilySituation::query()->delete();
        HemLenderScaleCriteria::query()->delete();
        HemScaleCategory::query()->delete();
        HemFamilySituation::query()->delete();
        Lender::query()->delete();
    }
}
