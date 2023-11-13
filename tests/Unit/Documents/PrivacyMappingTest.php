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

    /** @test */
    public function it_maps_partner_that_is_a_credit_licensee()
    {
        $user = User::factory()->create(['username' => 'PLAN.070543']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

        $this->assertEqualsCanonicalizing([
            'acl.entityName' => 'Loan Market Pty Ltd',
            'acl.address' => 'Level 26/111 Eagle Street, BRISBANE CITY QLD 4000 Australia',
            'acl.email' => 'compliance@loanmarket.com.au',
            'acl.number' => '390222',
            'acl.abn' => '89105230019',
            'broker.name' => 'Jane Reptest',
            'broker.entityName' => 'N/A',
            'broker.address' => 'NETLEY SA 5037 Australia',
            'broker.phone' => '0400000000',
            'broker.number' => '656565',
            'broker.abn' => '8877665599',
            'customer.name' => 'Jane Smith',
            'sign.date' => '[[d|1]]',
            'sign.signature' => '[[s|1]]',
        ], $privacy);

    }

    /** @test */
    public function it_maps_an_introducer_that_is_a_credit_rep_of_a_license()
    {
        $user = User::factory()->create(['username' => 'PLAN.070541']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

        $this->assertEqualsCanonicalizing([
            'acl.entityName' => 'Bobs Finance House Pty Ltd',
            'acl.address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'acl.email' => 'creditlicence@nodifi.com.au',
            'acl.number' => '43214321',
            'acl.abn' => '22233445566',
            'broker.name' => 'Bob Lictest',
            'broker.entityName' => 'N/A',
            'broker.address' => 'NETLEY SA 5037 Australia',
            'broker.phone' => '0422222222',
            'broker.number' => '112233',
            'broker.abn' => '112233442211',
            'customer.name' => 'Jane Smith',
            'sign.date' => '[[d|1]]',
            'sign.signature' => '[[s|1]]',
        ], $privacy);
    }

    /** @test */
    public function it_maps_an_introducer_that_is_an_employee_of_a_credit_license()
    {
        $user = User::factory()->create(['username' => 'PLAN.070545']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $privacy = (new PrivacyForApplicant())($application->primaryApplicant())->data();

        $this->assertEqualsCanonicalizing([
            'acl.entityName' => 'Bobs Finance House Pty Ltd',
            'acl.address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'acl.email' => 'creditlicence@nodifi.com.au',
            'acl.number' => '43214321',
            'acl.abn' => '22233445566',
            'broker.name' => 'Bobs Finance House Pty Ltd',
            'broker.entityName' => 'Bobs Finance House Pty Ltd',
            'broker.address' => '123 Main Street, ADELAIDE SA 5000 Australia',
            'broker.phone' => '',
            'broker.number' => '22334455',
            'broker.abn' => '22233445566',
            'customer.name' => 'Jane Smith',
            'sign.date' => '[[d|1]]',
            'sign.signature' => '[[s|1]]',
        ], $privacy);
    }
}
