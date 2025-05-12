<?php

namespace Tests\Feature\Box;

use App\Box\Box;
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
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use PHPUnit\Framework\Attributes\Test;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class BoxTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    const BOX_SIGN_TEST_FILE = 1226356990681;

    const BOX_TEST_FOLDER = 203635431518;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake()->except([CreateFoldersForApplication::class]);

        $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
            new Blake2b(),
            InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=') // This was generated with base64_encode(Str::random(32))
        ));
    }

    #[Test]
    public function it_returns_a_list_of_files(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            ListItemsInFolderRequest::class => MockResponse::fixture('it_returns_a_list_of_files'),
        ]);

        /** @var Box $box */
        $box = app(Box::class);

        $files = $box->getFilesInFolder(self::BOX_TEST_FOLDER);

        $this->assertTrue($files->count() >= 1, 'Count of files in folder not > 1');
        $this->assertTrue($files->pluck('name')->contains('decree.md'), 'decree.md does not exist');
    }

    #[Test]
    public function it_can_create_box_folder(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            MockResponse::fixture('create_box_folder_nodifi_cloud'),
            MockResponse::fixture('create_box_folder_tenant'),
            MockResponse::fixture('create_box_folder_applications'),
            MockResponse::fixture('create_box_folder_partner'),
            MockResponse::fixture('create_box_folder_group'),
            MockResponse::fixture('create_box_folder_client'),
        ]);

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->consumerIndividual()->create();
        $application->box()->delete();

        CreateFoldersForApplication::dispatchSync($application);

        $application->refresh();

        $this->assertNotNull($application->box);
        $this->assertIsNumeric($application->box->folder);
        $this->assertIsNumeric($application->box->b2c_folder);
    }

    #[Test]
    public function it_uploads_a_file_to_box(): void
    {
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

        $application = Application::factory()->targetAssister()->withBox()->consumerIndividual()->create();
        $application->box()->delete();

        CreateFoldersForApplication::dispatch($application);

        $application->refresh();

        Storage::put('testfile.txt', Str::random(512));

        /** @var Box $box */
        $box = app(Box::class);

        $file = $box->uploadFromStorage('testfile.txt', $application->box->folder);

        $this->assertNotNull($file);
    }

    #[Test]
    public function it_returns_box_token(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
        ]);

        $this
            ->getJson(route('box-token'), $this->authenticateAs(User::firstWhere('username', 'testing.admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertNotNull($response->json('token'));
            });
    }

    #[Test]
    public function it_creates_an_esign_request(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            CreateSignRequest::class => MockResponse::fixture('it_creates_an_esign_request_create_sign_request'),
            CancelSignRequest::class => MockResponse::fixture('it_creates_an_esign_request_cancel_sign_request'),
        ]);

        $response = CreateSignRequest::make(['sam@samgreenwood.me'], [self::BOX_SIGN_TEST_FILE], self::BOX_TEST_FOLDER)->send();

        $this->assertTrue($response->successful());

        $cancelResponse = CancelSignRequest::make($response->dto()->id)->send();

        $this->assertTrue($cancelResponse->successful());
        $this->assertEquals('cancelled', $cancelResponse->dto()->status);
    }

    #[Test]
    public function it_downscopes_a_token(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token'),
        ]);

        /** @var Box $box */
        $box = app(Box::class);

        $token = $box->scopedToken(self::BOX_TEST_FOLDER, [
            BoxScope::BaseExplorer,
            BoxScope::ItemUpload,
            BoxScope::ItemDownload,
        ]);

        $this->assertNotNull($token);
    }

    #[Test]
    public function it_downscopes_a_token_with_empty_values(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token_with_empty_values'),
        ]);

        /** @var Box $box */
        $box = app(Box::class);

        $token = $box->scopedToken();

        $this->assertNotNull($token);
    }

    #[Test]
    public function it_will_error_if_unable_to_upload(): void
    {
        $this->expectException(DocumentGenerationFailed::class);

        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            Box::class => MockResponse::fixture('box-response-error'),
        ]);

        Storage::put('testfile.txt', Str::random(512));

        /** @var Box $box */
        $box = app(Box::class);

        $box->uploadFromContent(
            'testfile.txt',
            'test content ignore',
            12345678
        );
    }

    #[Test]
    public function returns_a_folder_id_of_zero_when_folder_name_is_reserved(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            CreateFolder::class => MockResponse::fixture('box_folder_conflict_error_name_temporarily_reserved'),
        ]);

        $box = app(Box::class);

        $folder = $box->createFolder('BoxConflict-NameTemporarilyReserved', self::BOX_TEST_FOLDER);

        $this->assertEquals(0, $folder->id);
    }

    #[Test]
    public function it_returns_the_folder_when_it_already_exists(): void
    {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            CreateFolder::class => MockResponse::fixture('box_folder_conflict_error_item_in_use'),
        ]);

        $box = app(Box::class);

        $response = $box->createFolder('BoxConflict-ItemInUse', self::BOX_TEST_FOLDER);

        $this->assertEquals(145342170946, $response->id);
        $this->assertEquals('BoxConflict-ItemInUse', $response->name);
    }
}
