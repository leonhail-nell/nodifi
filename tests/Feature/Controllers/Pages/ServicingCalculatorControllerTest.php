<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Tools
 */
class ServicingCalculatorControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_returns_the_correct_page_data(): void
    {
        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.servicing-calculator.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ServicingCalculatorPage')
                ->where('lenders', [])
            );
    }

    /** @test */
    public function it_returns_an_error_for_required_fields()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.servicing-calculator.index'))
            ->followingRedirects()
            ->post(route('inertia.servicing-calculator.calculate'), [])
            ->assertInertiaHasErrors(
                'net_monthly_total_income_primary_applicant',
                'applicants',
                'relationship_status',
                'dependant_count',
                'residential_status',
                'state'
            );
    }

    /** @test */
    public function it_returns_an_error_for_applicant_incomes_fields()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.servicing-calculator.index'))
            ->followingRedirects()
            ->post(route('inertia.servicing-calculator.calculate'), [
                'applicants' => 2,
            ])
            ->assertInertiaHasErrors(
                'net_monthly_total_income_primary_applicant',
                'net_monthly_total_income_secondary_applicant',
                'relationship_status',
                'dependant_count',
                'residential_status',
                'state'
            )
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ServicingCalculatorPage')
            );
    }

    /** @test */
    public function it_returns_lenders_result()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->from(route('inertia.servicing-calculator.index'))
            ->followingRedirects()
            ->post(route('inertia.servicing-calculator.calculate'), [
                'applicants' => 2,
                'net_monthly_total_income_primary_applicant' => 1000,
                'net_monthly_total_income_secondary_applicant' => 1000,
                'relationship_status' => 'Single',
                'dependant_count' => 0,
                'residential_status' => 'Employer Provided',
                'state' => 'SA',

            ])
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ServicingCalculatorPage')
                ->where('lenders', function ($value) {
                    return count($value) > 0;
                })
            );
    }
}
