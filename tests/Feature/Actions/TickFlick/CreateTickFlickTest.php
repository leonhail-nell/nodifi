<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\TickFlick;

use App\Actions\TickFlick\CreateTickFlick;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use App\Models\Application\Application;
use App\User;
use Database\Seeders\Tests\TickFlickTestSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\InvokesActions;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

/**
 * @group TickFlick
 */
class CreateTickFlickTest extends TenantedTestCase
{
    use InvokesActions;
    use MocksForrest;

    private CreateTickFlick $action;

    private CreateTickFlickRequest $request;

    private User $user;

    /** @var class-string[] */
    protected array $seeders = [
        TickFlickTestSeeder::class,
    ];

    public function setUp(): void
    {
        parent::setUp();

        $this->user = $this->resolveActor('tickflick-2');

        $this->app->bind('request', fn () => Request::create('/', 'POST', [
            'group_id' => $this->user->groups->first()->id,
            'owner_user_id' => $this->user->id,
            'loan_type' => 'Asset Finance',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'person_1_other_phone' => '0411111111',
            'notes' => str_pad('', 100, 'z'),
        ])->setUserResolver(fn () => $this->user));

        $this->request = $this->app->get(CreateTickFlickRequest::class);
    }

    /** @test */
    public function it_creates_application_and_lead_with_correct_data()
    {
        $this->invokeAction(CreateTickFlick::class, $this->request);

        $application = Application::with('leads')->first();
        $lead = $application->leads->first();

        $this->assertEquals($this->user->groups->first()->id, $application->group->id);
        $this->assertEquals($this->user->id, $application->owner->id);
        $this->assertEquals($application->id, $lead->application_id);
        $this->assertEquals('Consumer - Individual', $lead->application_type);
        $this->assertEquals('Asset Finance', $lead->loan_type);
        $this->assertEquals('Tick n Flick', $lead->form);
        $this->assertEquals(1, $lead->form_version);
        $this->assertEquals('No', $lead->finance_for_business_purposes);
        $this->assertEquals('Basil', $lead->person_1_first_name);
        $this->assertEquals('Fawlty', $lead->person_1_last_name);
        $this->assertEquals('a@a.com', $lead->person_1_email);
        $this->assertEquals('0400000000', $lead->person_1_mobile);
        $this->assertEquals('0411111111', $lead->person_1_other_phone);
        $this->assertEquals(str_pad('', 100, 'z'), $lead->notes);
    }

    /** @test */
    public function it_creates_application_and_lead_and_fires_correct_events()
    {
        Event::fake([
            ApplicationCreated::class,
            LeadCreated::class,
        ]);

        $this->invokeAction(CreateTickFlick::class, $this->request);

        Event::assertDispatched(ApplicationCreated::class);
        Event::assertDispatched(LeadCreated::class);
    }
}
