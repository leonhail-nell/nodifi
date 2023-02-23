<?php

namespace Tests\Feature\Postman\Authentication;

use App\Http\Controllers\BoxController;
use App\Jobs\CreateBox;
use App\Models\Application\Application;
use App\Models\Application\Box;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Request;
use Mockery;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Dashboard
 * @group Dashboard-Metrics
 */
class BoxControllerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();
    }

    /** @test */
    public function it_can_create_box_folder()
    {
        // Bus::fake(CreateBox::class);
        /** @var \App\Models\Application\Application */
        $application = factory(Application::class)->states([
            'target-assister',
            'with-box',
            'consumer-individual',
        ])->create();

        /** @var \App\Http\Controllers\BoxController */
        tap(App::make(BoxController::class), function($box) use ($application) {
            $result = $box->createFolder($application->id,'testing.localhost');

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
}