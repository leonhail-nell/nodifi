<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class SubmitApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_submits_an_application_to_lender(): void
    {
        $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->put(route('inertia.applications.submit', [
                'application' => $application->guid,
                'lenderSubmission' => true,
            ]))
            ->assertOk();
    }

    /**
     * @test
     */
    public function it_submits_an_application_to_assister(): void
    {
        $applciation = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->followingRedirects()
            ->put(route('inertia.applications.submit', [
                'application' => $applciation->guid,
                'lenderSubmission' => false,
            ]))
            ->assertOk();
    }

    /**
     * @test
     */
    public function it_fails_when_submitting_to_lender_without_permissions(): void
    {
        $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

        $this->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->put(route('inertia.applications.submit', [
                'application' => $application->guid,
                'lenderSubmission' => true,
            ]))
            ->assertForbidden();
    }

    /**
     * @test
     */
    public function it_fails_when_submitting_to_assister_without_permissions(): void
    {
        $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

        $this->actingAs($this->resolveActor('user'))
            ->followingRedirects()
            ->put(route('inertia.applications.submit', [
                'application' => $application->guid,
                'lenderSubmission' => false,
            ]))
            ->assertForbidden();
    }
}
