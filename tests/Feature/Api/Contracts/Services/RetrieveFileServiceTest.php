<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class RetrieveFileServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_retrieve_files_from_application(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.txt'), 'sample.txt');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.json'), 'sample.json');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.docx'), 'sample.docx');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.pdf'), 'sample.pdf');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('sample.png'), 'sample.png');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('sample.jpeg'), 'sample.jpeg');
        Storage::putFileAs($application->file_path, UploadedFile::fake()->image('sample.jpg'), 'sample.jpg');

        $this
            ->postJson(
                route('run-service', 'retrieve'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk()
            ->assertJsonSchema('schemas/services/retrieve-file.json');
    }

    /** @test */
    public function it_prevents_access_to_files_for_an_application_the_user_cannot_access()
    {
        Passport::actingAs($this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->owned()->create();

        $this
            ->postJson(route('run-service', 'retrieve'), [
                'application' => $application->guid,
                'prefix' => 'morris',
            ])
            ->assertForbidden();
    }
}
