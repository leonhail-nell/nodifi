<?php

namespace Tests\Feature\Patches;

use App\Models\Application\AssisterSubmission;
use App\Models\Application\Loan;
use MyAppsPhaseOnePatch;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class MyAppsPhaseOneTest extends TenantedTestCase
{
    /** @test */
    public function it_maps_loan_fields_correctly()
    {
        /** @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->create([
            'quoted_term_months' => 12,
            'requested_term_months' => null,
            'quoted_payment_terms' => 'In Arrears',
            'requested_payment_terms' => null,
            'quoted_balloon' => 5000.00,
            'requested_balloon' => null,
            'lead_loan_amount' => 35000.00,
            'requested_required_loan_amount' => null,
            'quoted_broker_fee' => 1333.00,
            'requested_broker_fee' => null 
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);
        // dd($loan->toArray());
        tap($loan->refresh(), function (Loan $loan) {
            $this->assertEquals(12, $loan->requested_term_months);
            $this->assertEquals('In Arrears', $loan->requested_payment_terms);
            $this->assertEquals(5000.00, $loan->requested_balloon);
            $this->assertEquals(35000.00, $loan->requested_required_loan_amount);
            $this->assertEquals(1333.00, $loan->requested_broker_fee);
        });
    }

    /** @test */
    public function it_does_not_set_the_application_target_to_lender()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'target' => null,
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertNull($application->fresh()->target);
    }

    /** @test */
    public function it_does_not_set_application_target_to_assister()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'target' => null,
        ]);

        $application->loan()->save(
            FactoryHelpers::factory('loans')->make([
                'submit_to_lender' => 'nodifi',
            ])
        );

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertNull($application->fresh()->target);
    }

    /** @test */
    public function it_correctly_differentiates_plenti_asset_and_personal()
    {
        /** @var \App\Models\Application\Loan $personal */
        $personal = FactoryHelpers::factory('loans')->create([
            'quoted_lender_selected' => 'Plenti',
            'loan_type' => 'Unsecured'
        ]);

        /** @var \App\Models\Application\Loan $asset */
        $asset = FactoryHelpers::factory('loans')->states('with-application')->create([
            'quoted_lender_selected' => 'Plenti'
        ]);


        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertSame('api-personal-plenti', $personal->fresh()->selected_lender_quote_algorithm_slug);
        $this->assertSame('nod-asset-plenti', $asset->fresh()->selected_lender_quote_algorithm_slug);
    }

    /** @test */
    public function it_does_not_modify_lender_quote_algorithm_for_non_plenti_asset_finance()
    {
        /** @var \App\Models\Application\Loan $asset */
        $asset = FactoryHelpers::factory('loans')->states('with-application')->create([
            'quoted_lender_selected' => 'NowFinance',
        ]);
        $asset->application->purchases()->save(
            FactoryHelpers::factory('purchases')->create([
                'kind_id' => '9-1',
            ])
        );

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertSame('api-personal-now-finance', $asset->fresh()->selected_lender_quote_algorithm_slug);
    }

    /**
     * @test
     */
    public function it_ignores_unrecognised_quoted_lender_selected_values() {
        /** @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->create([
            'quoted_lender_selected' => 'Some Unrecognised Lender',
            'selected_lender_quote_algorithm_slug' => null,
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertNull($loan->fresh()->selected_lender_quote_algorithm_slug);
    }

    /**
     * @test
     * @dataProvider selectedLenderSlugProvider
     */
    public function it_sets_selected_lender_quote_algorithm_slug(
        ?string $quotedLenderSelected,
        ?string $lenderQuoteAlgorithmSlug
    ) {
        /** @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->create([
            'quoted_lender_selected' => $quotedLenderSelected,
            'selected_lender_quote_algorithm_slug' => null,
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertSame($lenderQuoteAlgorithmSlug, $loan->fresh()->selected_lender_quote_algorithm_slug);
    }

    public function selectedLenderSlugProvider(): iterable
    {
        yield 'Wisr Auto' => ['Wisr Auto', 'nod-asset-wisr-auto'];
        yield 'ANZ Edge' => ['ANZ Edge', 'nod-asset-anz-edge'];
        yield 'ANZ Other Wheels' => ['ANZ Other Wheels', 'nod-asset-anz-other-wheels'];
        yield 'Angle' => ['Angle', 'nod-asset-angle'];
        yield 'AFS' => ['AFS', 'nod-asset-afs'];
        yield 'Wisr PL' => ['Wisr PL', 'nod-personal-wisr'];
        yield 'AMMF' => ['AMMF', 'nod-asset-ammf'];
        yield 'SocietyOne' => ['SocietyOne', 'api-personal-society-one'];
        yield 'Society One' => ['Society One', 'api-personal-society-one'];
        yield 'NowFinance' => ['NowFinance', 'api-personal-now-finance'];
        yield 'Now Finance' => ['Now Finance', 'api-personal-now-finance'];
        yield 'Plenti' => ['Plenti', 'nod-asset-plenti'];
        yield 'Macquarie' => ['Macquarie', 'nod-asset-macquarie'];
        yield 'Pepper' => ['Pepper', 'nod-asset-pepper'];
        yield 'Metro' => ['Metro', 'nod-asset-metro'];
        yield 'Capital' => ['Capital', 'nod-asset-capital'];
        yield 'First Mac' => ['First Mac', 'nod-asset-first-mac'];
        yield 'Nab' => ['Nab', 'nod-asset-nab'];
        yield 'Westpac' => ['Westpac', 'nod-asset-westpac'];
        yield 'Pepper Consumer' => ['Pepper Consumer', 'nod-asset-pepper-consumer'];
        yield 'Liberty' => ['Liberty', 'nod-asset-liberty'];
        yield 'Liberty Commercial' => ['Liberty Commercial', 'nod-asset-liberty-commercial'];
        yield 'Latitude' => ['Latitude', 'nod-asset-latitude'];
        yield 'Resimac' => ['Resimac', 'nod-asset-resimac'];
        yield 'Morris' => ['Morris', 'nod-asset-morris'];
        yield 'Grow' => ['Grow', 'nod-asset-grow'];
        yield 'Flexi Commercial' => ['Flexi Commercial', 'nod-asset-flexi-commercial'];
        yield 'Selfco Leasing' => ['Selfco Leasing', 'nod-asset-selfco-leasing'];
        yield 'Not set' => [null, null];
    }
}
