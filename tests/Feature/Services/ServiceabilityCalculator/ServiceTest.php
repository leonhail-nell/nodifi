<?php

namespace Tests\Feature\Services\ServiceabilityCalculator;

use Illuminate\Http\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group Serviceability
 */
class ServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    protected function setUp(): void
    {
        parent::setUp();

        config(['features.serviceability_calculator.enabled' => true]);

        $this->actor = $this->resolveActor('admin');
    }

    public static function numberOfApplicantsProvider(): iterable
    {
        yield 'Missing' => [null, Response::HTTP_BAD_REQUEST];

        yield 'One' => [1, Response::HTTP_OK];

        yield 'Three' => [3, Response::HTTP_BAD_REQUEST];
    }

    public static function dependantCountProvider(): iterable
    {
        yield 'Missing' => [null, Response::HTTP_BAD_REQUEST];

        yield 'One' => [1, Response::HTTP_OK];

        yield 'Two' => [2, Response::HTTP_OK];

        yield 'Three' => [3, Response::HTTP_OK];

        yield 'Four' => [4, Response::HTTP_OK];

        yield 'Five' => [5, Response::HTTP_OK];

        yield 'Six' => [6, Response::HTTP_OK];

        yield 'Seven' => [7, Response::HTTP_OK];

        yield 'Eight' => [8, Response::HTTP_OK];

        yield 'Nine' => [9, Response::HTTP_BAD_REQUEST];
    }

    public static function relationshipStatusProvider(): iterable
    {
        yield 'Missing' => [null, Response::HTTP_BAD_REQUEST];

        yield 'Partnered' => ['Partnered', Response::HTTP_OK];

        yield 'Single' => ['Single', Response::HTTP_OK];

        yield 'Spaghetti' => ['Spaghetti', Response::HTTP_BAD_REQUEST];
    }

    public static function residentialStatusProvider(): iterable
    {
        yield 'Missing' => [null, Response::HTTP_BAD_REQUEST];

        yield 'Boarder' => ['Boarder', Response::HTTP_OK];

        yield 'Employer Provided' => ['Employer Provided', Response::HTTP_OK];

        yield 'Living With Parents' => ['Living With Parents', Response::HTTP_OK];

        yield 'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied', Response::HTTP_OK];

        yield 'Own Outright' => ['Own Outright', Response::HTTP_OK];

        yield 'Renter - Agent' => ['Renter - Agent', Response::HTTP_OK];

        yield 'Renter - Private' => ['Renter - Private', Response::HTTP_OK];

        yield 'The Streets' => ['The Streets', Response::HTTP_BAD_REQUEST];
    }

    public static function stateProvider(): iterable
    {
        yield 'Missing' => [null, Response::HTTP_BAD_REQUEST];

        yield 'ACT' => ['ACT', Response::HTTP_OK];

        yield 'NSW' => ['NSW', Response::HTTP_OK];

        yield 'NT' => ['NT', Response::HTTP_OK];

        yield 'QLD' => ['QLD', Response::HTTP_OK];

        yield 'SA' => ['SA', Response::HTTP_OK];

        yield 'TAS' => ['TAS', Response::HTTP_OK];

        yield 'VIC' => ['VIC', Response::HTTP_OK];

        yield 'WA' => ['WA', Response::HTTP_OK];

        yield 'Hutt River' => ['Hutt River', Response::HTTP_BAD_REQUEST];
    }

    /** @test */
    public function it_can_determine_loan_serviceability(): void
    {
        $this
            ->postJson(
                route('run-serviceability-calculator'),
                $this->serviceabilityInput(),
                $this->authenticateAsActor()
            )
            ->assertOk();
    }

    /** @test */
    public function it_requires_numeric_values_for_optional_fields(): void
    {
        $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'new_commitment_monthly_payment' => 'string',
                'accommodation_expense' => 'string',
                'credit_card_limit' => 'string',
                'owner_occupied_mortgage_balance' => 'string',
                'other_liability_expenses' => 'string',
                'general_living_declared' => 'string',
                'net_monthly_total_income_secondary_applicant' => 'string',
                'net_monthly_total_income_non_borrowing_spouse' => 'string',
            ]), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', [
                'new_commitment_monthly_payment',
                'accommodation_expense',
                'credit_card_limit',
                'owner_occupied_mortgage_balance',
                'other_liability_expenses',
                'general_living_declared',
                'net_monthly_total_income_secondary_applicant',
                'net_monthly_total_income_non_borrowing_spouse',
            ]);
    }

    /** @test */
    public function it_requires_values_greater_than_zero_for_numeric_fields(): void
    {
        $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'new_commitment_monthly_payment' => -1,
                'accommodation_expense' => -1,
                'credit_card_limit' => -1,
                'owner_occupied_mortgage_balance' => -1,
                'other_liability_expenses' => -1,
                'general_living_declared' => -1,
                'net_monthly_total_income_non_borrowing_spouse' => -1,
            ]), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', [
                'new_commitment_monthly_payment',
                'accommodation_expense',
                'credit_card_limit',
                'owner_occupied_mortgage_balance',
                'other_liability_expenses',
                'general_living_declared',
                'net_monthly_total_income_non_borrowing_spouse',
            ]);
    }

    /** @test */
    public function it_allows_zero_values_for_certain_numeric_fields(): void
    {
        $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'new_commitment_monthly_payment' => 0,
                'accommodation_expense' => 0,
                'credit_card_limit' => 0,
                'owner_occupied_mortgage_balance' => 0,
                'other_liability_expenses' => 0,
                'net_monthly_total_income_secondary_applicant' => 0,
                'net_monthly_total_income_non_borrowing_spouse' => 0,
            ]), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_OK);
    }

    /**
     * @test
     *
     * @dataProvider numberOfApplicantsProvider
     */
    public function it_requires_a_valid_number_of_applicants(?int $applicants, int $status): void
    {
        $response = $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'applicants' => $applicants,
            ]), $this->authenticateAsActor())
            ->assertStatus($status);

        if ($status === Response::HTTP_BAD_REQUEST) {
            $response->assertJsonPath('fields', [
                'applicants',
            ]);
        }
    }

    /** @test */
    public function it_requires_secondary_applicant_income_if_two_applicents(): void
    {
        $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'applicants' => 2,
            ]), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', [
                'net_monthly_total_income_secondary_applicant',
            ]);
    }

    /** @test */
    public function it_requires_secondary_applicant_income_greater_than_or_equal_to_zero(): void
    {
        $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'applicants' => 2,
                'net_monthly_total_income_secondary_applicant' => -1,
            ]), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', [
                'net_monthly_total_income_secondary_applicant',
            ]);
    }

    /**
     * @test
     *
     * @dataProvider dependantCountProvider
     */
    public function it_requires_a_valid_number_of_dependants(?int $dependants, int $status): void
    {
        $response = $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'dependant_count' => $dependants,
            ]), $this->authenticateAsActor())
            ->assertStatus($status);

        if ($status === Response::HTTP_BAD_REQUEST) {
            $response->assertJsonPath('fields', [
                'dependant_count',
            ]);
        }
    }

    /**
     * @test
     *
     * @dataProvider relationshipStatusProvider
     */
    public function it_requires_a_valid_relationship_status(?string $relationshipStatus, int $status): void
    {
        $response = $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'relationship_status' => $relationshipStatus,
            ]), $this->authenticateAsActor())
            ->assertStatus($status);

        if ($status === Response::HTTP_BAD_REQUEST) {
            $response->assertJsonPath('fields', [
                'relationship_status',
            ]);
        }
    }

    /**
     * @test
     *
     * @dataProvider residentialStatusProvider
     */
    public function it_requires_a_valid_residential_status(?string $residentialStatus, int $status): void
    {
        $response = $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'residential_status' => $residentialStatus,
            ]), $this->authenticateAsActor())
            ->assertStatus($status);

        if ($status === Response::HTTP_BAD_REQUEST) {
            $response->assertJsonPath('fields', [
                'residential_status',
            ]);
        }
    }

    /**
     * @test
     *
     * @dataProvider stateProvider
     */
    public function it_requires_a_valid_state(?string $state, int $status): void
    {
        $response = $this
            ->postJson(route('run-serviceability-calculator'), $this->serviceabilityInput([
                'state' => $state,
            ]), $this->authenticateAsActor())
            ->assertStatus($status);

        if ($status === Response::HTTP_BAD_REQUEST) {
            $response->assertJsonPath('fields', [
                'state',
            ]);
        }
    }

    protected function serviceabilityInput(array $overrides = []): array
    {
        return array_merge([
            'new_commitment_monthly_payment' => 2000,
            'accommodation_expense' => 4000,
            'credit_card_limit' => 10000,
            'owner_occupied_mortgage_balance' => 600000,
            'other_liability_expenses' => 1,
            'general_living_declared' => 2000,
            'applicants' => 1,
            'relationship_status' => 'Single',
            'dependant_count' => 0,
            'residential_status' => 'Mortgage - Owner Occupied',
            'net_monthly_total_income_primary_applicant' => 10000,
            'net_monthly_total_income_secondary_applicant' => null,
            'net_monthly_total_income_non_borrowing_spouse' => null,
            'state' => 'SA',
        ], $overrides);
    }
}
