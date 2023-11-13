<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Actions\CreditGuideAndQuote;
use App\Models\Application\Application;
use App\User;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

class CreditGuideAndQuoteMappingTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_maps_partner_that_is_a_credit_licensee()
    {
        $user = User::factory()->create(['username' => 'PLAN.070543']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

        $this->assertMatchesSnapshot($creditGuideAndQuote);
    }

    /** @test */
    public function it_maps_an_introducer_that_is_a_credit_rep_of_a_license()
    {
        $user = User::factory()->create(['username' => 'PLAN.070541']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

        $this->assertMatchesSnapshot($creditGuideAndQuote);
    }

    /** @test */
    public function it_maps_an_introducer_that_is_an_employee_of_a_credit_license()
    {
        $user = User::factory()->create(['username' => 'PLAN.070545']);
        $application = Application::factory()->consumerIndividual()->create(['owner_user_id' => $user->id]);

        $creditGuideAndQuote = (new CreditGuideAndQuote())($application->primaryApplicant())->data();

        $this->assertMatchesSnapshot($creditGuideAndQuote);
    }
}
