<?php

namespace Tests\Feature\Controllers;

use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

/**
 * @group SupportingDocuments
 */
class SupportDocumentControllerTest extends TenantedTestCase
{
    /** @test */
    public function it_can_load_the_document_upload_endpoint()
    {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()->consumerIndividual()->create();

        $this
            ->getJson(route('applications.supporting-documents', $application))
            ->assertOk();
    }

    /** @test */
    public function it_cannot_load_document_upload_for_an_application_that_is_inaccessible()
    {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()->consumerIndividual()->owned()->create();

        $this
            ->getJson(route('applications.supporting-documents', $application))
            ->assertForbidden();
    }
}
