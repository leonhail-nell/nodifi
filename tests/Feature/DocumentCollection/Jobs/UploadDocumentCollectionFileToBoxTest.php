<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\DocumentCollection\Jobs\UploadDocumentCollectionFileToBox;
use App\Models\Application\Box;
use App\Models\Application\DocumentCollectionFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Queue::fake()->except([
        CreateFoldersForApplication::class,
        UploadDocumentCollectionFileToBox::class,
    ]);
    Storage::fake();

    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=')
    ));
});

it('saves a reference to the file in box on the model', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('upload_testfile'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->withPerson()
        ->create();

    $file
        ->documentCollectionRequest
        ->application
        ->box()
        ->save(Box::factory()->create());

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(5);

    expect($file->refresh())
        ->box_id
        ->toBe('1317581049016');
});

it('handles when there is no stored file attached to the model', function () {
    Saloon::fake([]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->withPerson()
        ->create();

    $file
        ->documentCollectionRequest
        ->application
        ->box()
        ->save(Box::factory()->create());

    UploadDocumentCollectionFileToBox::dispatchSync($file);
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'Cannot upload file to Box as document collection file record does not have an attached file.',
);

it('handles when there is no subject attached to the model', function () {
    Saloon::fake([]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()->create();

    $file
        ->documentCollectionRequest
        ->application
        ->box()
        ->save(Box::factory()->create());

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'Cannot upload file to Box as document collection file record does not have an attached subject.',
);

it('creates folders for application if they do not exist', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_tenant'),
        MockResponse::fixture('create_box_folder_applications'),
        MockResponse::fixture('create_box_folder_partner'),
        MockResponse::fixture('create_box_folder_group'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('upload_testfile'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->withPerson()
        ->create();

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(10);

    expect($file->refresh())
        ->box_id
        ->toBe('1317581049016');
});

it('fails if a folder was unable to be created', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('box-response-error'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->withPerson()
        ->create();

    $file
        ->documentCollectionRequest
        ->application
        ->box()
        ->save(Box::factory()->create());

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);
})->throws(
    exception: InvalidArgumentException::class,
    exceptionMessage: 'The provided document collection request does not have a subject Box folder.'
);

it('fails when the file is not uploaded', function () {
    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('box-response-error'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->withPerson()
        ->create();

    $file
        ->documentCollectionRequest
        ->application
        ->box()
        ->save(Box::factory()->create());

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'The file was unable to be uploaded to Box.'
);
