<?php

namespace Tests\Unit\Listeners;

use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

class SalesforceEventSubscriberNonQueueTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();
        Passport::actingAs($this->resolveActor('admin'));
    }

    public static function sfExternalDataProvider(): iterable
    {
        yield 'Oppurnity Id only' => [['sf-opportunity' => 'oppurnity-id']];

        yield 'Lead Id only' => [['sf-lead' => 'lead-id']];
    }

    #[Test]
    public function it_wont_create_file_not_if_any_lead_opportunity_id_doesnt_exist(): void
    {
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()->create();
        $application->assisterSubmissions()->save(
            AssisterSubmission::factory()->active()->make([
                'external_data' => [],
            ])
        );

        $this
            ->withResourceType('file-notes')
            ->doCreate([
                'type' => 'file-notes',
                'attributes' => [
                    'sf-comment-body' => 'Hello, this is a file note created from test.',
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertNotFound();
    }

    #[DataProvider('sfExternalDataProvider')]
    #[Test]
    public function it_will_create_file_note(
        array $assisterSubmission,
    ): void {
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()->create();
        $application->assisterSubmissions()->save(
            AssisterSubmission::factory()->active()->make([
                'external_data' => $assisterSubmission,
            ])
        );

        $this
            ->withResourceType('file-notes')
            ->doCreate([
                'type' => 'file-notes',
                'attributes' => [
                    'sf-comment-body' => 'Hello, this is a file note created from test.',
                ],
                'relationships' => [
                    'application' => [
                        'data' => [
                            'type' => 'applications',
                            'id' => (string) $application->getKey(),
                        ],
                    ],
                ],
            ])
            ->assertStatus(Response::HTTP_CREATED);
    }
}
