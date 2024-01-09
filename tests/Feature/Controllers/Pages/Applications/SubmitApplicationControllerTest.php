<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('submits an application to lender', function () {
    $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->put(route('inertia.applications.submit', [
            'application' => $application->guid,
            'lenderSubmission' => true,
        ]))
        ->assertOk();
});

it('submits an application to assister', function () {
    $applciation = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->followingRedirects()
        ->put(route('inertia.applications.submit', [
            'application' => $applciation->guid,
            'lenderSubmission' => false,
        ]))
        ->assertOk();
});

it('fails when submitting to lender without permissions', function () {
    $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

    $this->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->put(route('inertia.applications.submit', [
            'application' => $application->guid,
            'lenderSubmission' => true,
        ]))
        ->assertForbidden();
});

it('fails when submitting to assister without permissions', function () {
    $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->owned()->create();

    $this->actingAs($this->resolveActor('user'))
        ->followingRedirects()
        ->put(route('inertia.applications.submit', [
            'application' => $application->guid,
            'lenderSubmission' => false,
        ]))
        ->assertForbidden();
});
