<?php

namespace Tests\Feature\Box;

use App\Box\Box;
use App\Box\DataTransferObjects\Folder;
use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Box\Requests\CancelSignRequest;
use App\Box\Requests\CreateFolder;
use App\Box\Requests\CreateSignRequest;
use App\Box\Requests\DownscopeTokenRequest;
use App\Box\Requests\ListItemsInFolderRequest;
use App\Box\Requests\TokenRequest;
use App\Box\Requests\UploadFile;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Application;
use App\User;
use Illuminate\Http\Response as IlluminateResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Exceptions\Request\ClientException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MatchesSnapshots::class,
)->group('Box');

beforeEach(function () {
    Queue::fake()->except([CreateFoldersForApplication::class]);

    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=') // This was generated with base64_encode(Str::random(32))
    ));
});

it('returns a list of files', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        ListItemsInFolderRequest::class => MockResponse::fixture('it_returns_a_list_of_files'),
    ]);

    $box = app(Box::class);

    $files = $box->getFilesInFolder(203635431518);

    expect($files->count())->toBeGreaterThanOrEqual(1)
        ->and($files->pluck('name'))->toContain('decree.md');
});

it('can create a box folder', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_nodifi_cloud'),
        MockResponse::fixture('create_box_folder_tenant'),
        MockResponse::fixture('create_box_folder_applications'),
        MockResponse::fixture('create_box_folder_partner'),
        MockResponse::fixture('create_box_folder_group'),
        MockResponse::fixture('create_box_folder_client'),
    ]);

    $application = Application::factory()
        ->targetAssister()
        ->consumerIndividual()
        ->createQuietly();

    $application->box()->delete();

    CreateFoldersForApplication::dispatchSync($application);
    $application->refresh();

    expect($application->box)->not->toBeNull()
        ->and($application->box->folder)->toBeNumeric()
        ->and($application->box->b2c_folder)->toBeNumeric();
});

it('uploads a file to box', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::fixture('create_box_folder_nodifi_cloud'),
        MockResponse::fixture('create_box_folder_tenant'),
        MockResponse::fixture('create_box_folder_applications'),
        MockResponse::fixture('create_box_folder_partner'),
        MockResponse::fixture('create_box_folder_group'),
        MockResponse::fixture('create_box_folder_client'),
        UploadFile::class => MockResponse::fixture('upload_testfile'),
    ]);

    $application = Application::factory()
        ->targetAssister()
        ->withBox()
        ->consumerIndividual()
        ->createQuietly();

    $application->box()->delete();

    CreateFoldersForApplication::dispatch($application);
    $application->refresh();

    Storage::put('testfile.txt', Str::random(512));

    $box = app(Box::class);
    $file = $box->uploadFromStorage('testfile.txt', $application->box->folder);

    expect($file)->not->toBeNull();
});

it('returns a box token', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
    ]);

    $response = getJson(
        route('box-token'),
        $this->authenticateAs(User::firstWhere('username', 'testing.admin'))
    );

    $response->assertOk();
    expect($response->json('token'))->not->toBeNull();
});

it('creates an esign request', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        CreateSignRequest::class => MockResponse::fixture('it_creates_an_esign_request_create_sign_request'),
        CancelSignRequest::class => MockResponse::fixture('it_creates_an_esign_request_cancel_sign_request'),
    ]);

    $response = CreateSignRequest::make(['sam@samgreenwood.me'], [1226356990681], 203635431518)->send();

    expect($response->successful())->toBeTrue();

    $cancelResponse = CancelSignRequest::make($response->dto()->id)->send();

    expect($cancelResponse->successful())->toBeTrue()
        ->and($cancelResponse->dto()->status)->toBe('cancelled');
});

it('downscopes a token', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token'),
    ]);

    $box = app(Box::class);

    $token = $box->scopedToken(203635431518, [
        BoxScope::BaseExplorer,
        BoxScope::ItemUpload,
        BoxScope::ItemDownload,
    ]);

    expect($token)->not->toBeNull();
});

it('downscopes a token with empty values', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token_with_empty_values'),
    ]);

    $box = app(Box::class);
    $token = $box->scopedToken();

    expect($token)->not->toBeNull();
});

it('errors if unable to upload', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        Box::class => MockResponse::fixture('box-response-error'),
    ]);

    Storage::put('testfile.txt', Str::random(512));

    $box = app(Box::class);

    expect(fn () => $box->uploadFromContent('testfile.txt', 'test content ignore', 12345678))
        ->toThrow(DocumentGenerationFailed::class);
});

it('returns folder id of zero when folder name is reserved', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        CreateFolder::class => MockResponse::fixture('box_folder_conflict_error_name_temporarily_reserved'),
    ]);

    $box = app(Box::class);
    $folder = $box->createFolder('BoxConflict-NameTemporarilyReserved', 203635431518);

    expect($folder->id)->toBe(0);
});

it('returns the folder when it already exists', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        CreateFolder::class => MockResponse::fixture('box_folder_conflict_error_item_in_use'),
    ]);

    $box = app(Box::class);
    $response = $box->createFolder('BoxConflict-ItemInUse', 203635431518);

    expect($response->id)->toBe(145342170946)
        ->and($response->name)->toBe('BoxConflict-ItemInUse');
});

it('sanitises folder name', function (string $folderName, string $expected) {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        CreateFolder::class => MockResponse::make([
            'id' => 123456,
            'name' => $expected,
        ], 200),
    ]);

    $box = app(Box::class);
    $box->createFolder($folderName, 203635431518);

    Saloon::mockClient()->assertSent(CreateFolder::class, function (CreateFolder $request) use ($expected) {
        return $request->body()->all()['name'] === $expected;
    });
})->with([
    'Valid folder name' => ['Bank Statements-John Doe and Jane Doe-001', 'Bank Statements-John Doe and Jane Doe-001'],
    'Leading/Trailing whitespace' => ['    Bank Statements-John Doe and Jane Doe-001   ', 'Bank Statements-John Doe and Jane Doe-001'],
    'Special names' => ['Bank Statements-John Doe..and.Jane Doe-001', 'Bank Statements-John Doe-and-Jane Doe-001'],
    'Slashes' => ['Bank Statements-John Doe/and\\Jane Doe-001', 'Bank Statements-John Doe-and-Jane Doe-001'],
    'Non-printable ASCII' => ["Bank Statements\x07John Doe and Jane Doe0x00001", 'Bank Statements-John Doe and Jane Doe-001'],
    'Unicode outside BMP' => ["Bank Statements\u{1F600}John Doe and Jane Doe-001", 'Bank Statements-John Doe and Jane Doe-001'],
]);

it('throws when attempting to create a nested structure without any folders', function (string $path) {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
    ]);

    $box = app(Box::class);

    expect(fn () => $box->createNestedFolder($path, 203635431518))
        ->toThrow(InvalidArgumentException::class, 'Cannot create nested folder from empty path');
})->with([
    'completely empty' => '',
    'no folder names' => '/',
]);

it('can create a set of nested folders', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::make(['id' => 1, 'name' => 'one']),
        MockResponse::make(['id' => 2, 'name' => 'two']),
        MockResponse::make(['id' => 3, 'name' => 'three']),
        MockResponse::make(['id' => 4, 'name' => 'four']),
    ]);

    $box = app(Box::class);

    expect($box->createNestedFolder('one/two/three/four', 203635431518))
        ->toBeInstanceOf(Folder::class)
        ->id->toBe(4)
        ->name->toBe('four');
});

it('will continue if a folder already exists', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::make(['id' => 1, 'name' => 'one']),
        MockResponse::make([
            'code' => 'item_name_in_use',
            'context_info' => [
                'conflicts' => [
                    [
                        'id' => 2,
                    ],
                ],
            ],
        ], IlluminateResponse::HTTP_CONFLICT),
        MockResponse::make(['id' => 3, 'name' => 'three']),
        MockResponse::make(['id' => 4, 'name' => 'four']),
    ]);

    $box = app(Box::class);

    expect($box->createNestedFolder('one/two/three/four', 203635431518))
        ->toBeInstanceOf(Folder::class)
        ->id->toBe(4)
        ->name->toBe('four');
});

it('will still return last folder if the entire structure already exists', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::make([
            'code' => 'item_name_in_use',
            'context_info' => [
                'conflicts' => [
                    [
                        'id' => 1,
                    ],
                ],
            ],
        ], IlluminateResponse::HTTP_CONFLICT),
        MockResponse::make([
            'code' => 'item_name_in_use',
            'context_info' => [
                'conflicts' => [
                    [
                        'id' => 2,
                    ],
                ],
            ],
        ], IlluminateResponse::HTTP_CONFLICT),
        MockResponse::make([
            'code' => 'item_name_in_use',
            'context_info' => [
                'conflicts' => [
                    [
                        'id' => 3,
                    ],
                ],
            ],
        ], IlluminateResponse::HTTP_CONFLICT),
        MockResponse::make([
            'code' => 'item_name_in_use',
            'context_info' => [
                'conflicts' => [
                    [
                        'id' => 4,
                    ],
                ],
            ],
        ], IlluminateResponse::HTTP_CONFLICT),
    ]);

    $box = app(Box::class);

    expect($box->createNestedFolder('one/two/three/four', 203635431518))
        ->toBeInstanceOf(Folder::class)
        ->id->toBe(4)
        ->name->toBe('four');
});

it('will still throw if other failures occur', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
        MockResponse::make(['id' => 1, 'name' => 'one']),
        MockResponse::make([
            'code' => 'item_name_in_use',
            'context_info' => [
                'conflicts' => [
                    [
                        'id' => 2,
                    ],
                ],
            ],
        ], IlluminateResponse::HTTP_CONFLICT),
        MockResponse::make([
            'code' => 'operation_blocked_temporary',
        ], IlluminateResponse::HTTP_CONFLICT),
    ]);

    $box = app(Box::class);

    expect(fn () => $box->createNestedFolder('one/two/three/four', 203635431518))
        ->toThrow(ClientException::class);
});

it('caches the token after the first authentication', function () {
    Saloon::fake([
        TokenRequest::class => MockResponse::fixture('box_token_request'),
    ]);

    $box = app(Box::class);

    $firstToken = $box->token();
    $secondToken = $box->token();

    expect($firstToken)->toBe($secondToken)
        ->and(Cache::get('box_token'))->toBe($firstToken);

    Saloon::assertSent(TokenRequest::class, 1);
});

it('will retry on token failure', function () {
    Saloon::fake([
        MockResponse::make([], IlluminateResponse::HTTP_UNAUTHORIZED),
        MockResponse::make([], IlluminateResponse::HTTP_UNAUTHORIZED),
        MockResponse::fixture('box_token_request'),
    ]);

    $box = app(Box::class);

    expect($box->token())->not->toBeNull();

    Saloon::assertSentCount(3);
});
