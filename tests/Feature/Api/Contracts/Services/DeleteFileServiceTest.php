<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));

    Storage::fake();
});

it('can delete a file from application', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.txt'), 'sample.txt');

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

    Storage::assertMissing("{$application->file_path}/sample.txt");
});

it('cannot delete files for an inaccessible application', function () {
    Passport::actingAs($this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->owned()->create();

    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.txt'), 'sample.txt');

    $this
        ->postJson(
            route('run-service', 'delete-file'),
            [
                'application' => $application->guid,
                'file' => 'sample.txt',
            ],
            $this->authenticateAs($this->resolveActor('user'))
        )
        ->assertForbidden();

    Storage::assertExists("{$application->file_path}/sample.txt");
});
