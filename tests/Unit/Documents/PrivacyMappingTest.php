<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\PrivacyForApplicant;
use App\Models\Application\Application;
use App\User;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

class PrivacyMappingTest extends TenantedTestCase
{
    use MatchesSnapshots;

    public function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2017-06-15');
    }

    /** @test */
    public function it_maps_partner_that_is_a_credit_licensee()
    {
        $user = User::factory()->create(['username' => 'PLAN.070543']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

        unset($privacy['logoPath']);

        $this->assertEqualsCanonicalizing([
            'currentDate' => '15-06-2017',
            'partnerAbn' => '9988778899',
            'customerName' => 'Jane Smith',
            'partnerLegalEntityName' => 'Janes Finance Pty Ltd',
            'partnerPhone' => 'N/A',
            'partnerFullAddress' => 'N/A',
        ], $privacy);

    }

    /** @test */
    public function it_maps_an_introducer_that_is_a_credit_rep_of_a_license()
    {
        $user = User::factory()->create(['username' => 'PLAN.070541']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

        unset($privacy['logoPath']);

        $this->assertEqualsCanonicalizing([
            'currentDate' => '15-06-2017',
            'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'partnerAbn' => '22233445566',
            'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
            'custoemrName' => 'Jane Smith',
            'partnerPhone' => 'N/A',
        ], $privacy);
    }

    /** @test */
    public function it_maps_an_introducer_that_is_an_employee_of_a_credit_license()
    {
        $user = User::factory()->create(['username' => 'PLAN.070545']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

        unset($privacy['logoPath']);

        $this->assertEqualsCanonicalizing([
            'currentDate' => '15-06-2017',
            'partnerFullAddress' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'partnerAbn' => '22233445566',
            'partnerLegalEntityName' => 'Bobs Finance House Pty Ltd',
            'custoemrName' => 'Jane Smith',
            'partnerPhone' => 'N/A',
        ], $privacy);
    }
}
