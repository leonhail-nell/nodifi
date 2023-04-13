<?php

namespace Tests\Feature\Controllers;

use App\Http\Controllers\BoxController;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\App;
use Illuminate\Testing\TestResponse;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class BoxControllerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    /** @test */
    public function it_can_create_box_folder()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->withBox()->consumerIndividual()->create();

        /** @var \App\Http\Controllers\BoxController */
        tap(App::make(BoxController::class), function ($box) use ($application) {
            $result = $box->createFolder($application->id, 'testing.localhost');

            $this->assertNotNull($result['folder']);
            $this->assertNotNull($result['token']);
            $this->assertNotNull($result['iframe_url']);
            $this->assertNotNull($result['b2c_folder']);
            $this->assertNotNull($result['b2c_token']);
            $this->assertNotNull($result['b2c_iframe_url']);
        });

        $box = $application->box->first();

        $this->assertNotNull($box->folder);
        $this->assertNotNull($box->b2c_folder);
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
