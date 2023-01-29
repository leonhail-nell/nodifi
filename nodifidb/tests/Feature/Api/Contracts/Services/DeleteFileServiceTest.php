<?php

namespace Tests\Feature\Api\Contracts\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class DeleteFileServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_delete_a_file_from_application()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->create();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('sample.txt'), 'sample.txt');

        $this
            ->postJson(
                route('run-service', 'delete-file'),
                [
                    'application' => $application->guid,
                    'file' => 'sample.txt',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk()
            ->assertJsonSchema('schemas/services/delete-file.json');
    }
}
