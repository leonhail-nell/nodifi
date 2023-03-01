<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\RateEstimate;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Declarations;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class DeclarationTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_rate_estimate_declarations_object()
    {
        $application = factory(Application::class)->state('with-commitments')->create();
        $application->loan()->save(
            factory(Loan::class)->make([
                'selected_lender_quote_algorithm_slug' => 'nod-asset-wisr',
            ])
        );

        $this->assertMatchesJsonSnapshot(
            $declarations = Declarations::fromModel($application)->toArray()
        );

        $this->assertTrue($declarations['accessSeekerCreditReportConsent']);
        $this->assertTrue($declarations['electronicCommunicationConsent']);
        $this->assertTrue($declarations['meetsEligibility']);
        $this->assertTrue($declarations['privacyConsent']);
    }
}
