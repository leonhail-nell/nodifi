<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Scenarios;

use App\Actions\Scenarios\StoreScenario;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\Scenarios\StoreScenarioRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Scenarios
 */
class StoreScenarioTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use MocksSnowflakes;

    public static function itStoresAScenarioFromRequestProvider(): iterable
    {
        yield 'Standard Consumer Payload' => [
            [
                'type' => 'Consumer',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Consumer Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
            ], [
                'business_1_gst_registered' => null,
                'business_1_abn_number' => null,
                'finance_for_business_purposes' => 'No',
                'financials_available' => null,
            ],
        ];

        yield 'Consumer With Unwanted Commercial Data Payload' => [
            [
                'type' => 'Consumer',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Consumer Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'business_1_gst_registered' => null,
                'business_1_abn_number' => null,
                'finance_for_business_purposes' => 'No',
                'financials_available' => null,
            ],
        ];

        yield 'Standard Commercial Payload' => [
            [
                'type' => 'Commercial',
                'owner' => 1,
                'group' => 1,
                'name' => 'Test Commercial Scenario',
                'description' => 'This is the desciption for a test scenario.',
                'strengths' => 'The strengths for a test scenario.',
                'concerns' => 'Concerns for a test scenario.',
                'notes' => 'Notes for a test scenario.',
                'financialsAvailable' => 'The available finances for a test scenario.',
                'abn' => '81 670 317 692',
                'gst' => true,
            ], [
                'business_1_gst_registered' => 'Yes',
                'business_1_abn_number' => '81 670 317 692',
                'finance_for_business_purposes' => 'Yes',
                'financials_available' => 'The available finances for a test scenario.',
            ],
        ];
    }

    /**
     * @test
     *
     * @dataProvider itStoresAScenarioFromRequestProvider
     */
    public function it_stores_a_scenario_from_request(array $payload, array $expected): void
    {
        Event::fake();
        Date::setTestNow('2022-06-24');

        $user = $this->resolveActor('admin');
        $this->app->bind('request',
            fn () => Request::create('/', 'POST', $payload)->setUserResolver(fn () => $user)
        );

        $request = $this->app->get(StoreScenarioRequest::class);
        $scenario = $this->app->get(StoreScenario::class)->__invoke($request);

        $this->assertInstanceOf(Application::class, $scenario);
        $this->assertEquals(1, $scenario->owner_user_id);
        $this->assertEquals(1, $scenario->group_id);
        $this->assertCount(1, $scenario->leads);

        $lead = $scenario->leads->first();
        $this->assertEquals(Form::scenario()->value, $lead->form);
        $this->assertEquals(1, $lead->form_version);
        $this->assertEquals($payload['name'], $lead->name);
        $this->assertEquals($payload['description'], $lead->description);
        $this->assertEquals($payload['strengths'], $lead->strengths);
        $this->assertEquals($payload['concerns'], $lead->concerns);
        $this->assertEquals($payload['notes'], $lead->notes);
        $this->assertEquals($expected['finance_for_business_purposes'], $lead->finance_for_business_purposes);
        $this->assertEquals($expected['financials_available'], $lead->financials_available);
        $this->assertEquals($expected['business_1_abn_number'], $lead->business_1_abn_number);
        $this->assertEquals($expected['business_1_gst_registered'], $lead->business_1_gst_registered);

        Event::assertDispatched(fn (ApplicationCreated $event) => $event->application->id === $scenario->id);
        Event::assertDispatched(fn (LeadCreated $event) => $event->lead->id === $lead->id);
    }
}
