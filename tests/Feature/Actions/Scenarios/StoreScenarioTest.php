<?php

declare(strict_types=1);

use App\Actions\Scenarios\StoreScenario;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Requests\Pages\Scenarios\StoreScenarioRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    MocksSnowflakes::class,
)->group('Scenarios');

it('stores a scenario from request', function (array $payload, array $expected) {
    Event::fake();
    Date::setTestNow('2022-06-24');

    $user = $this->resolveActor('admin');

    $this->app->bind('request',
        fn () => Request::create('/', 'POST', $payload)->setUserResolver(fn () => $user)
    );

    $request = $this->app->get(StoreScenarioRequest::class);
    $scenario = $this->app->get(StoreScenario::class)->__invoke($request);

    expect($scenario)->toBeInstanceOf(Application::class);
    expect($scenario->owner_user_id)->toEqual(1);
    expect($scenario->group_id)->toEqual(1);
    expect($scenario->leads)->toHaveCount(1);

    $lead = $scenario->leads->first();
    expect($lead->form)->toEqual(Form::scenario()->value);
    expect($lead->form_version)->toEqual(1);
    expect($lead->name)->toEqual($payload['name']);
    expect($lead->description)->toEqual($payload['description']);
    expect($lead->strengths)->toEqual($payload['strengths']);
    expect($lead->concerns)->toEqual($payload['concerns']);
    expect($lead->notes)->toEqual($payload['notes']);
    expect($lead->finance_for_business_purposes)->toEqual($expected['finance_for_business_purposes']);
    expect($lead->financials_available)->toEqual($expected['financials_available']);
    expect($lead->business_1_abn_number)->toEqual($expected['business_1_abn_number']);
    expect($lead->business_1_gst_registered)->toEqual($expected['business_1_gst_registered']);

    Event::assertDispatched(fn (ApplicationCreated $event) => $event->application->id === $scenario->id);
    Event::assertDispatched(fn (LeadCreated $event) => $event->lead->id === $lead->id);
})->with('itStoresAScenarioFromRequestProvider');

dataset('itStoresAScenarioFromRequestProvider', function () {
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
});
