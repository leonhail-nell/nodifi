<?php

declare(strict_types=1);

use App\Box\Box as BoxBox;
use App\Box\DataTransferObjects\File;
use App\Box\Jobs\CreateFoldersForApplication;
use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Jobs\UploadDocumentCollectionFileToBox;
use App\Models\Application\Application;
use App\Models\Application\Box;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Mockery\MockInterface;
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
    Queue::fake(CreateFoldersForApplication::class);

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('upload_testfile'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson()
        ->create();

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(3);

    expect($file->refresh())
        ->box_id
        ->toBe('1317581049016');
});

it('handles when there is no stored file attached to the model', function () {
    Queue::fake(CreateFoldersForApplication::class);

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
    Queue::fake(CreateFoldersForApplication::class);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->create();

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

    Saloon::assertSentCount(8);

    expect($file->refresh())
        ->box_id
        ->toBe('1317581049016');
});

it('fails if a folder was unable to be created', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('box-response-error'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson()
        ->create();

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);
})->throws(
    exception: InvalidArgumentException::class,
    exceptionMessage: 'The provided document collection request does not have a document collection Box folder.'
);

it('fails when the file is not uploaded', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
        MockResponse::fixture('box-response-error'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson()
        ->create();

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.json',
    );

    UploadDocumentCollectionFileToBox::dispatchSync($file);
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'The file was unable to be uploaded to Box.'
);

it('names the files that are uploaded to box', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            'first_name' => 'Haydn',
            'middle_name' => 'James',
            'last_name' => 'Smith',
        ]))
        ->create([
            'type' => DocumentType::Centrelink,
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.pdf',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            ->withSomeOfArgs('haydn-james-smith-centrelink-20250304111213.pdf')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});

it('names files with no extension', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            'first_name' => 'Haydn',
            'middle_name' => 'James',
            'last_name' => 'Smith',
        ]))
        ->create([
            'type' => DocumentType::Centrelink,
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test', 2048),
        name: 'test',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            ->withSomeOfArgs('haydn-james-smith-centrelink-20250304111213')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});

it('names files with multiple extensions', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            'first_name' => 'Haydn',
            'middle_name' => 'James',
            'last_name' => 'Smith',
        ]))
        ->create([
            'type' => DocumentType::Centrelink,
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test.blade.php', 2048),
        name: 'test.blade.php',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            ->withSomeOfArgs('haydn-james-smith-centrelink-20250304111213.php')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});

it('names files with subjects with no name', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            'id' => '1234',
            'first_name' => null,
            'middle_name' => '',
            'last_name' => null,
        ]))
        ->create([
            'type' => DocumentType::Centrelink,
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.pdf',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            ->withSomeOfArgs('person1234-centrelink-20250304111213.pdf')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});

it('names files with subjects with long names', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            // The max length of these database fields is 40 characters.
            'first_name' => 'this name is exactly forty characters...',
            'middle_name' => 'this name is exactly forty characters...',
            'last_name' => 'this name is exactly forty characters...',
        ]))
        ->create([
            'type' => DocumentType::Centrelink,
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.pdf',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            // Box support file names up to 255 characters.
            ->withSomeOfArgs('this-name-is-exactly-forty-characters...-this-name-is-exactly-forty-characters...-this-name-is-exactly-forty-characters...-centrelink-20250304111213.pdf')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});

it('names files with subjects with problematic names', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            // Box item names cannot have the characters '\/<>:`'.
            'first_name' => "Ha\/ydn",
            'middle_name' => 'Ja<m>es:::',
            'last_name' => '``Sm\/:i<th>>>>>>',
        ]))
        ->create([
            'type' => DocumentType::Centrelink,
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.pdf',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            ->withSomeOfArgs('haydn-james-smith-centrelink-20250304111213.pdf')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});

it('names the custom files that are uploaded to box', function () {
    Queue::fake(CreateFoldersForApplication::class);

    Date::setTestNow('2025-03-04 11:12:13');

    Saloon::fake([
        MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    /** @var \App\Models\Application\DocumentCollectionFile $file */
    $file = DocumentCollectionFile::factory()
        ->for(DocumentCollectionRequest::factory()->for(Application::factory()->withBox()))
        ->withPerson(Person::factory()->create([
            'first_name' => 'Haydn',
            'middle_name' => 'James',
            'last_name' => 'Smith',
        ]))
        ->create([
            'type' => DocumentType::Custom,
            'custom_name' => 'BROKER - This is my really long custom name for my document',
        ]);

    $file->storeFile(
        file: UploadedFile::fake()->create('test.pdf', 2048),
        name: 'test.pdf',
    );

    test()->partialMock(BoxBox::class, function (MockInterface $mock) {
        $mock
            ->shouldReceive('uploadFromContent')
            ->withSomeOfArgs('haydn-james-smith-broker-this-is-my-really-long-custom-name-for-my-document-20250304111213.pdf')
            ->andReturn(new File(['id' => '123', 'name' => '']));
    });

    UploadDocumentCollectionFileToBox::dispatchSync($file);

    Saloon::assertSentCount(2);

    expect($file->refresh())
        ->box_id
        ->toBe('123');
});
