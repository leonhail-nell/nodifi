<?php

declare(strict_types=1);

use App\Box\Box;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Enablement\Data\Responses\ApplicationFilesData;
use App\Enablement\Http\Controllers\ApplicationFilesController;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(ApplicationFilesController::class, function () {
    it('authorizes the endpoint', function () {
        getJson(
            uri: route('api.v2.applications.enablement.files', [
                'application' => 'not-an-app',
            ])
        )->assertUnauthorized();
    });

    it('returns not found', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(
            uri: route('api.v2.applications.enablement.files', [
                'application' => 'not-an-app',
            ])
        )->assertNotFound();
    });

    it('returns empty files with no application box related', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
        ]);

        $application = Application::factory()->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

        Passport::actingAs($actor);

        getJson(
            uri: route('api.v2.applications.enablement.files', [
                'application' => $application->guid,
            ])
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(ApplicationFilesData::class);

                expect($response->json())
                    ->boxReady->toBe(false)
                    ->boxFolder->toBe('')
                    ->boxToken->toBe(null);
            });

        Queue::assertPushed(CreateFoldersForApplication::class);
    });

    it('returns application files', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
        ]);

        $application = Application::factory()->withBox()->createQuietly([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

        Passport::actingAs($actor);

        $this->mock(
            Box::class,
            fn (MockInterface $mock) => $mock
                ->shouldReceive('scopedToken')
                ->once()
                ->andReturn('i-am-a-token')
        );

        getJson(
            uri: route('api.v2.applications.enablement.files', [
                'application' => $application->guid,
            ])
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($application) {
                expect($response)->toHaveDataStructure(ApplicationFilesData::class);

                expect($response->json())
                    ->boxReady->toBe(true)
                    ->boxFolder->toBe((string) $application->box->folder)
                    ->boxToken->toBe('i-am-a-token');
            });

        Queue::assertNotPushed(CreateFoldersForApplication::class);
    });
});
