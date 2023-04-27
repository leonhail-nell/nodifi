<?php

namespace Tests\Feature\Box;

use App\Box\Box;
use App\Box\Jobs\CreateFoldersForApplication;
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

        $files = $box->getFilesInFolder(203635431518);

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

        $success = $box->uploadFromStorage('testfile.txt', $application->box->folder);

        $this->assertTrue($success);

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
}
