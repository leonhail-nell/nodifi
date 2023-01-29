<?php

namespace Tests\Feature\Api\Contracts\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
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
    public function it_can_retrieve_files_from_application()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->create();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('sample.txt'), 'sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('sample.json'), 'sample.json');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('sample.docx'), 'sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('sample.pdf'), 'sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('sample.png'), 'sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('sample.jpeg'), 'sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('sample.jpg'), 'sample.jpg');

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
}
