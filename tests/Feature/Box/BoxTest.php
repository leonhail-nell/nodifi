<?php

namespace Tests\Feature\Box;

use App\Box\Box;
use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Box\Requests\CancelSignRequest;
use App\Box\Requests\CreateSignRequest;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class BoxTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    const BOX_SIGN_TEST_FILE = 1226356990681;
    const BOX_TEST_FOLDER = 203635431518;

    public function setUp(): void
    {
        parent::setUp();
        if (! file_exists(config('boxapi.private_key_file'))) {
            $this->markTestSkipped();
        }
    }

    /** @test */
    public function it_returns_a_list_of_files()
    {
        /** @var Box $box */
        $box = app(Box::class);

        $files = $box->getFilesInFolder(self::BOX_TEST_FOLDER);

        $this->assertTrue($files->count() >= 1, 'Count of files in folder not > 1');
        $this->assertTrue($files->pluck('name')->contains('decree.md'), 'decree.md does not exist');
    }

    /** @test */
    public function it_can_create_box_folder()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->consumerIndividual()->create();
        $application->box()->delete();

        CreateFoldersForApplication::dispatchSync($application);

        $application->refresh();

        $this->assertNotNull($application->box);
        $this->assertIsNumeric($application->box->folder);
        $this->assertIsNumeric($application->box->b2c_folder);
    }

    /** @test */
    public function it_uploads_a_file_to_box()
    {
        $application = Application::factory()->targetAssister()->withBox()->consumerIndividual()->create();
        $application->box()->delete();

        dispatch_sync(new CreateFoldersForApplication($application));

        $application->refresh();

        Storage::put('testfile.txt', Str::random(512));

        /** @var Box $box */
        $box = app(Box::class);

        $file = $box->uploadFromStorage('testfile.txt', $application->box->folder);

        $this->assertNotNull($file);

    }

    /** @test */
    public function it_returns_box_token()
    {
        $this
            ->getJson(route('box-token'), $this->authenticateAs(User::firstWhere('username', 'testing.admin')))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertNotNull($response->json('token'));
            });
    }

    /** @test */
    public function it_creates_an_esign_request()
    {
        $response = CreateSignRequest::make('sam@samgreenwood.me', [self::BOX_SIGN_TEST_FILE], self::BOX_TEST_FOLDER)->send();

        $this->assertTrue($response->successful());

        $cancelResponse = CancelSignRequest::make($response->dto()->id)->send();

        $this->assertTrue($cancelResponse->successful());
        $this->assertEquals('cancelled', $cancelResponse->dto()->status);
    }

    /**
     * @test
     */
    public function it_downscopes_a_token(): void
    {
        /** @var Box $box */
        $box = app(Box::class);

        $token = $box->scopedToken(self::BOX_TEST_FOLDER, [
            BoxScope::BaseExplorer,
            BoxScope::ItemUpload,
            BoxScope::ItemDownload,
        ]);

        $this->assertNotNull($token);
    }

    /**
     * @test
     */
    public function it_downscopes_a_token_with_empty_values(): void
    {
        /** @var Box $box */
        $box = app(Box::class);

        $token = $box->scopedToken();

        $this->assertNotNull($token);
    }
}
