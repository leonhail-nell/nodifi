<?php

namespace Tests\Unit\Flex;

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\StateMethods\StateMethod;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Flex')]
class StateMethodTest extends TenantedTestCase
{
    #[Test]
    public function it_correctly_check_if_application_has_accountant_reference_and_self_employed(): void
    {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $application->getPrimaryPerson()->incomes()->save(
            Income::factory()->currentSelfEmployed()->create()
        )->application()->associate($application)->save();

        $this->assertEmpty($application->references->first->isAccountant());

        $this->stateMethodRequest($application, 'doesApplicantHaveAccountantReference', true);
    }

    #[Test]
    public function it_correctly_check_if_application_has_no_accountant_reference_and_not_self_employed(): void
    {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $this->stateMethodRequest($application, 'doesApplicantHaveAccountantReference', false);
    }

    private function stateMethodRequest(
        Application $application,
        string $method,
        bool $expected,
    ) {
        $stateMethod = new StateMethod($application, currentStep: 1, currentStatus: 'Valid');

        $this->assertSame(
            $expected,
            $stateMethod->run($method, false)
        );
    }
}
