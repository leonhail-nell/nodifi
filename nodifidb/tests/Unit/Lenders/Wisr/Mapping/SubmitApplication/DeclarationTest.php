<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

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
        $application = factory(Application::class)->state('with-commitments')->create();
        $person = $application->people()->save(
            factory(Person::class)->state('primary-person')->make()
        );
        $application->loan()->save(
            factory(Loan::class)->make([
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
