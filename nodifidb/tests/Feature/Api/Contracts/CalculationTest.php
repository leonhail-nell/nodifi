<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class CalculationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_list_calculation_resource()
    {
        /** @var \App\Models\Application\Application */
        FactoryHelpers::factory('applications', 20)
            ->state('consumer-individual')
            ->create();

        $this
            ->withResourceType('calculations')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/calculation.index.json');
    }

    /** @test */
    public function it_can_show_calculation_resource()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')
                            ->state('consumer-individual')
                            ->create();

        $this
            ->withResourceType('calculations')
            ->doRead($application->calculation->getKey())
            ->assertOk()
            ->assertFetchedOne($application->calculation)
            ->assertJsonSchema('schemas/calculation.show.json');
    }

    /**
     * @test
     *
     * @dataProvider applicationTypeProvider
     */
    public function it_sets_valid_application_type_enum_values(?string $applicationType)
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')
                            ->state('consumer-individual')
                            ->create();

        $application->calculation()->update(['application_type' => $applicationType]);

        $this
            ->withResourceType('calculations')
            ->doRead($application->calculation->getKey())
            ->assertOk()
            ->assertFetchedOne($application->calculation)
            ->assertJsonSchema('schemas/calculation.show.json');
    }

    /**
     * @test
     *
     * @dataProvider appLoanTypeProvider
     */
    public function it_sets_valid_app_loan_type_enum_values(?string $appLoanType)
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')
                            ->state('consumer-individual')
                            ->create();

        $application->calculation()->update(['app_loan_type' => $appLoanType]);

        $this
            ->withResourceType('calculations')
            ->doRead($application->calculation->getKey())
            ->assertOk()
            ->assertFetchedOne($application->calculation)
            ->assertJsonSchema('schemas/calculation.show.json');
    }

    public function applicationTypeProvider(): iterable
    {
        yield 'Consumer - Individual' => ['Consumer - Individual'];
        yield 'Consumer - Individual - Non Borrowing Spouse' => ['Consumer - Individual - Non Borrowing Spouse'];
        yield 'Consumer - Joint' => ['Consumer - Joint'];
        yield 'Commercial - Company' => ['Commercial - Company'];
        yield 'Commercial - Partnership' => ['Commercial - Partnership'];
        yield 'Commercial - PAYG Chattel Mortgage' => ['Commercial - PAYG Chattel Mortgage'];
        yield 'Commercial - Sole Trader' => ['Commercial - Sole Trader'];
        yield 'Commercial - Trust - Individual Trustee' => ['Commercial - Trust - Individual Trustee'];
        yield 'Commercial - Trust - Company Trustee' => ['Commercial - Trust - Company Trustee'];
        yield 'null' => [null];
    }

    public function appLoanTypeProvider(): iterable
    {
        yield 'Commercial Asset' => ['Commercial Asset'];
        yield 'Consumer Asset' => ['Consumer Asset'];
        yield 'Business Funding' => ['Business Funding'];
        yield 'Personal Loan' => ['Personal Loan'];
        yield 'null' => [null];
    }
}
