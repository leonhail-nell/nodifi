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
    Storage::fake();

    Passport::actingAs($this->resolveActor('admin'));
});

it('can retrieve files from application', function () {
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
});

it('prevents access to files for an application the user cannot access', function () {
    Passport::actingAs($this->resolveActor('user'));

    /** @var \App\Models\Application\Application */
    $application = Application::factory()->owned()->create();

    $this
        ->postJson(route('run-service', 'retrieve'), [
            'application' => $application->guid,
            'prefix' => 'morris',
        ])
        ->assertForbidden();
});
