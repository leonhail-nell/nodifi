<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Document;

use App\Models\Application\Application;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Documents
 */
class ListDocumentsControllerTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_returns_a_list_of_documents(): void
    {
        $application = Application::factory()->create();

        $this
            ->getJson(route('api.v2.documents.index', [
                'applicationGuid' => $application->guid,
            ]), $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->tap(fn ($response) => $this->assertMatchesSnapshot($response->json()));
    }

    /** @test */
    public function it_fails_when_an_application_is_not_provided(): void
    {
        $this
            ->getJson(route('api.v2.documents.index', [
                'applicationGuid' => 'garbage guid',
            ]), $this->authenticateAs($this->resolveActor('admin')))
            ->assertNotFound();
    }

    /** @test */
    public function it_is_authenticated(): void
    {
        $this
            ->getJson(route('api.v2.documents.index', [
                'applicationGuid' => 'garbage guid',
            ]))
            ->assertUnauthorized();
    }
}
