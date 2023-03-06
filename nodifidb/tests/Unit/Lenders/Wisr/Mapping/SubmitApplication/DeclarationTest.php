<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Declarations;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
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
    public function it_correctly_sets_declarations_object()
    {
        $application = Application::factory()->withCommitments()->create();
        $person = $application->people()->save(
            Person::factory()->primaryPerson()->make()
        );
        $application->loan()->save(
            Loan::factory()->make([
                'selected_lender_quote_algorithm_slug' => 'nod-asset-wisr',
            ])
        );

        $this->assertMatchesJsonSnapshot(
            $declarations = Declarations::fromModel($person)->toArray()
        );

        $this->assertTrue($declarations['acknowledgeWisrLendingCriteria']);
        $this->assertTrue($declarations['electronicCommunicationConsent']);
        $this->assertTrue($declarations['hardCreditEnquiryConsent']);
        $this->assertTrue($declarations['identityCheckConsent']);
        $this->assertTrue($declarations['legalAuthorityToSubmit']);
        $this->assertTrue($declarations['privacyConsent']);
    }
}
