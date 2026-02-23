<?php

declare(strict_types=1);

use App\Models\Application\DocumentCollectionFile;
use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Storage::fake();
});

it('can store a file', function () {
    $file = UploadedFile::fake()->create('test.json', 1024);

    /** @var \App\Models\Application\DocumentCollectionFile $documentCollectionFile */
    $documentCollectionFile = DocumentCollectionFile::factory()->create([
        'id' => 123,
    ]);

    $documentCollectionFile->storeFile($file);

    expect($documentCollectionFile->getFile())
        ->toBe('document-collection-files/123/test.json');
});

it('can store multiple files, and retrieve the most recent', function () {
    /** @var \App\Models\Application\DocumentCollectionFile $documentCollectionFile */
    $documentCollectionFile = DocumentCollectionFile::factory()->create([
        'id' => 123,
    ]);

    // File 1
    $tempFile = UploadedFile::fake()->create('test.json', 1024);
    Storage::putFileAs('/test/a', $tempFile, 'file.txt');
    $file1 = new File(Storage::path('/test/a/file.txt'));
    $documentCollectionFile->storeFile($file1);

    // We can't mock the dates on files in the test, so we have to wait a
    // second to differentiate the files.
    Sleep::for(1)->second();

    // File 2
    $file2 = UploadedFile::fake()->create('test.json', 1024);
    $documentCollectionFile->storeFile($file2);

    expect($documentCollectionFile->getFile())
        ->toBe('document-collection-files/123/test.json');

    expect($documentCollectionFile->getFiles()->all())
        ->toBe([
            'document-collection-files/123/test.json',
            'document-collection-files/123/file.txt',
        ]);
});

it('stores files with unique names when duplicates exist', function () {
    /** @var \App\Models\Application\DocumentCollectionFile $documentCollectionFile */
    $documentCollectionFile = DocumentCollectionFile::factory()->create([
        'id' => 123,
    ]);

    Storage::put('/test/a/file.txt', 'content1');
    $file1 = new File(Storage::path('/test/a/file.txt'));

    Storage::put('/test/a/file.txt', 'content2');
    $file2 = new File(Storage::path('/test/a/file.txt'));

    $documentCollectionFile->storeFile($file1);
    $documentCollectionFile->storeFile($file2);

    expect($documentCollectionFile->getFiles())
        ->toHaveCount(2);

    expect(Storage::exists('document-collection-files/123/file.txt'))
        ->toBeTrue();

    expect(Storage::exists('document-collection-files/123/file (1).txt'))
        ->toBeTrue();
});

it('can store files with a name', function () {
    /** @var \App\Models\Application\DocumentCollectionFile $documentCollectionFile */
    $documentCollectionFile = DocumentCollectionFile::factory()->create([
        'id' => 123,
    ]);

    Storage::put('/test/a/file.txt', 'content1');
    $file1 = new File(Storage::path('/test/a/file.txt'));

    $documentCollectionFile->storeFile($file1, 'customName.pdf');

    expect($documentCollectionFile->getFile())
        ->toBe('document-collection-files/123/customName.pdf');
});

it('removes invalid characters from a name', function () {
    /** @var \App\Models\Application\DocumentCollectionFile $documentCollectionFile */
    $documentCollectionFile = DocumentCollectionFile::factory()->create([
        'id' => 123,
    ]);

    Storage::put('/test/a/file.txt', 'content1');
    $file1 = new File(Storage::path('/test/a/file.txt'));

    $documentCollectionFile->storeFile($file1, '  cus\tom/Name.pdf  ');

    expect($documentCollectionFile->getFile())
        ->toBe('document-collection-files/123/customName.pdf');
});
