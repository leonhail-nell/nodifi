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

test('should require authorization when running retrieve service', function () {
    $this
        ->postJson(route('run-service', 'upload'), [])
        ->assertUnauthorized();
});

test('should require data payload when running retrieve service', function () {
    $this
        ->postJson(route('run-service', 'retrieve'), [], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
});

test('should be able to retrieve files from application guid', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
    Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
    Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
    Storage::putFileAs($application->file_path, UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

    $this
        ->postJson(
            route('run-service', 'retrieve'),
            [
                'application' => $application->guid,
                'prefix' => 'morris',
            ],
            $this->authenticateAs($this->resolveActor('user'))
        )
        ->assertJsonFragment([
            'files' => [
                'morris_sample.txt',
                'morris_sample.json',
                'morris_sample.docx',
                'morris_sample.pdf',
                'morris_sample.png',
                'morris_sample.jpeg',
                'morris_sample.jpg',
            ],
        ])
        ->assertOk();
});

test('should not be able to include files inside a folder when retriving files from application guid', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->create();

    Storage::putFileAs($application->file_path, UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
    Storage::putFileAs("{$application->file_path}/PDF", UploadedFile::fake()->create('morris_sample_generated_pdf.pdf'), 'morris_sample_generated_pdf.pdf');

    $this
        ->postJson(
            route('run-service', 'retrieve'),
            [
                'application' => $application->guid,
                'prefix' => 'morris',
            ],
            $this->authenticateAs($this->resolveActor('user'))
        )
        ->assertJsonFragment([
            'files' => [
                'morris_sample.txt',
            ],
        ])
        ->assertJsonMissing([
            'files' => [
                'morris_sample_generated_pdf.pdf',
            ],
        ])
        ->assertOk();
});

test('should require valid application when running retrieve service', function () {
    $this
        ->postJson(route('run-service', 'retrieve'), ['application' => 'a-random-invalid-application'], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['application']);
});

test('should require valid prefix when running retrieve service', function () {
    $this
        ->postJson(route('run-service', 'retrieve'), ['prefix' => null], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['prefix']);
});
