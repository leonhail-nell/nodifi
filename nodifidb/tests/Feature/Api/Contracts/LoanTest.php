<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\AssertionFailedError;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LoanTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_an_individual_loan()
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create();
        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     * @dataProvider loanLoanTypesProvider
     */
    public function it_sets_valid_target_enum_values(?string $loanType)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'loan_type' => $loanType
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    public function loanLoanTypesProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance'];
        yield 'Property Finance' => ['Property Finance'];
        yield 'Unsecured' => ['Unsecured'];
        yield 'Novated Lease' => ['Novated Lease'];
        yield 'Null' => [null];
    }

}
