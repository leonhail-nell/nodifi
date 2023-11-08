<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Document\TaxInvoiceRequest;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

class GetCustomerControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_returns_a_customer_from_a_person(): void
    {
        $application = Application::factory()->consumerIndividual()->create();

        $this
            ->getJson(
                route('api.v2.documents.tax-invoice-request.customer', [
                    'applicationGuid' => $application->guid,
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->tap(fn ($response) => $this->assertEquals(
                $application->primaryApplicant()->fullname(),
                $response->json()['name'])
            );
    }

    /** @test */
    public function it_returns_a_customer_from_a_business(): void
    {
        $application = Application::factory()->commercialEntity()->create();

        $this
            ->getJson(
                route('api.v2.documents.tax-invoice-request.customer', [
                    'applicationGuid' => $application->guid,
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->tap(function ($response) use ($application) {
                $this->assertEquals(
                    $application->primaryBusiness()->registered_business_name,
                    $response->json()['name']
                );

                $this->assertEquals(
                    $application->primaryBusiness()->abn_number,
                    $response->json()['abn']
                );
            });
    }

    /** @test */
    public function it_handles_no_application(): void
    {
        $this
            ->getJson(
                route('api.v2.documents.tax-invoice-request.customer', [
                    'applicationGuid' => 'haha fake application!',
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertNotFound();
    }

    /** @test */
    public function it_handles_no_primary_applicant(): void
    {
        $application = Application::factory()->create();

        $this
            ->getJson(
                route('api.v2.documents.tax-invoice-request.customer', [
                    'applicationGuid' => $application->guid,
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertNoContent(200);
    }

    /** @test */
    public function it_authenticates_when_returning_customer(): void
    {
        $application = Application::factory()->create();

        $this
            ->getJson(
                route('api.v2.documents.tax-invoice-request.customer', [
                    'applicationGuid' => $application->guid,
                ]),
            )
            ->assertUnauthorized();
    }

    /** @test */
    public function it_authorises_when_returning_customer(): void
    {
        $application = Application::factory()->create();

        $this
            ->getJson(
                route('api.v2.documents.tax-invoice-request.customer', [
                    'applicationGuid' => $application->guid,
                ]),
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertForbidden();
    }
}
