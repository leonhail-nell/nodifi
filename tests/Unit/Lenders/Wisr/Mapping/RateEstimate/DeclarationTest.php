<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\RateEstimate;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate\Declarations;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class DeclarationTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_rate_estimate_declarations_object(): void
    {
        $application = Application::factory()->withCommitments()->create();
        $application->loan()->save(
            Loan::factory()->make([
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

    /**
     * @test
     *
     * @dataProvider termGroupProvider
     */
    public function it_handles_rate_estimate_declarations_terms_per_term_group(
        string $lender,
        string $loanType,
    ): void {
        $application = Application::factory()->withCommitments()->create();
        $application->loan()->save(
            Loan::factory()->make([
                'loan_type' => $loanType,
                'selected_lender_quote_algorithm_slug' => $lender,
            ])
        );

        $this->assertMatchesJsonSnapshot(
            Declarations::fromModel($application)->toArray()
        );
    }

    public function termGroupProvider(): array
    {
        return [
            'wisr-asset-submission' => ['nod-personal-wisr', 'Secured'],
            'wisr-personal-submission' => ['nod-personal-wisr', 'Unsecured'],
        ];
    }
}
