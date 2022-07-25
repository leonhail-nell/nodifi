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
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        tap($loan->refresh(), function (Loan $loan) {
            $this->assertEquals(12, $loan->requested_term_months);
            $this->assertEquals('In Arrears', $loan->requested_payment_terms);
            $this->assertEquals(5000.00, $loan->requested_balloon);
            $this->assertEquals(35000.00, $loan->requested_required_loan_amount);
        });
    }

    /** @test */
    public function it_sets_application_target_to_lender()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'target' => null,
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertSame('Lender', $application->fresh()->target);
    }

    /** @test */
    public function it_sets_application_target_to_assister_for_lender_of_nodifi()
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

        $this->assertSame('Assister', $application->fresh()->target);
    }

    /** @test */
    public function it_correctly_differentiates_plenti_asset_and_personal()
    {
        /** @var \App\Models\Application\Loan $personal */
        $personal = FactoryHelpers::factory('loans')->create([
            'quoted_lender_selected' => 'Plenti',
        ]);

        /** @var \App\Models\Application\Loan $asset */
        $asset = FactoryHelpers::factory('loans')->states('with-application')->create([
            'quoted_lender_selected' => 'Plenti',
        ]);
        $asset->application->purchases()->save(
            FactoryHelpers::factory('purchases')->create([
                'kind_id' => '9-1',
            ])
        );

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

    /** @test */
    public function it_correctly_creates_assister_submission_records()
    {
        /** @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->states('with-application')->create([
            'submit_to_lender' => 'nodifi',
        ]);

        $loan->application->sub()->create([
            'sf_lead' => 'assister-submitted',
            'sf_scenario' => 'the-scenario',
            'sf_opportunity' => 'the-opportunity',
            'application_number' => 'the-application-number',
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        tap($loan->refresh()->application->assisterSubmissions()->first(), function (AssisterSubmission $assisterSubmission) use ($loan) {
            $this->assertSame(1, $assisterSubmission->assister_id);
            $this->assertSame(1, $assisterSubmission->active);

            $this->assertSame('assister-submitted', $assisterSubmission->external_data['sf-lead']);
            $this->assertSame('the-scenario', $assisterSubmission->external_data['sf-scenario']);
            $this->assertSame('the-opportunity', $assisterSubmission->external_data['sf-opportunity']);
            $this->assertSame('the-application-number', $assisterSubmission->external_data['sf-application-number']);

            $this->assertSame($loan->application->guid, $assisterSubmission->external_reference);
        });
    }

    /** @test */
    public function it_does_not_create_assister_submission_if_submit_to_lender_is_not_nodifi()
    {
        /** @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->states('with-application')->create([
            'submit_to_lender' => 'not-nodifi',
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertSame(0, $loan->refresh()->application->assisterSubmissions()->count());
    }

    /** @test */
    public function it_does_not_create_assister_submission_if_loan_not_considered_submitted_to_assister()
    {
        /** @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->states('with-application')->create([
            'submit_to_lender' => 'nodifi',
        ]);

        $loan->application->sub()->create([
            'sf_lead' => null,
        ]);

        $this->seed(MyAppsPhaseOnePatch::class);

        $this->assertSame(0, $loan->refresh()->application->assisterSubmissions()->count());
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
        yield 'Wisr' => ['Wisr', 'nod-personal-wisr'];
        yield 'Wisr Auto' => ['Wisr Auto', 'nod-asset-wisr-auto'];
        yield 'ANZ Edge' => ['ANZ Edge', 'nod-asset-anz-edge'];
        yield 'AFS' => ['AFS', 'nod-asset-afs'];
        yield 'Wisr PL' => ['Wisr PL', 'nod-personal-wisr'];
        yield 'AMMF' => ['AMMF', 'nod-asset-ammf'];
        yield 'SocietyOne' => ['SocietyOne', 'api-personal-society-one'];
        yield 'Society One' => ['Society One', 'api-personal-society-one'];
        yield 'NowFinance' => ['NowFinance', 'api-personal-now-finance'];
        yield 'Now Finance' => ['Now Finance', 'api-personal-now-finance'];
        yield 'Plenti' => ['Plenti', 'api-personal-plenti'];
        yield 'Not set' => [null, null];
    }
}
