<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('Services');

beforeEach(function () {
    Storage::fake();
});

test('should require authorization when running delete file service', function () {
    $this
        ->postJson(route('run-service', 'delete-file'), [])
        ->assertUnauthorized();
});

test('should require data payload when running delete file service', function () {
    $this
        ->postJson(route('run-service', 'delete-file'), [], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
});

test('should require valid application when running delete file service', function () {
    $this
        ->postJson(route('run-service', 'delete-file'), ['application' => 'a-random-invalid-application'], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['application']);
});

test('should require valid file when running delete file service', function () {
    $this
        ->postJson(route('run-service', 'delete-file'), ['file' => null], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['file']);
});

test('should be able to delete file from application', function () {
    $application = Application::factory()->create();

    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');

    $this
        ->postJson(
            route('run-service', 'delete-file'),
            [
                'application' => $application->guid,
                'file' => 'morris_sample.txt',
            ],
            $this->authenticateAs($this->resolveActor('user'))
        )
        ->assertOk();

    Storage::assertMissing("{$application->file_path}/morris_sample.txt");
});

test('should not be able to delete non existing file from application', function () {
    $application = Application::factory()->create();

    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample_existing.txt');

    $this
        ->postJson(
            route('run-service', 'delete-file'),
            [
                'application' => $application->guid,
                'file' => 'morris_sample.txt',
            ],
            $this->authenticateAs($this->resolveActor('user'))
        )
        ->assertOk();

    Storage::assertExists("{$application->file_path}/morris_sample_existing.txt");
});
