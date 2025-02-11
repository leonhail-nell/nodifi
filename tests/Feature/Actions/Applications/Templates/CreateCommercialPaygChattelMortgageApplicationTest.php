<?php

declare(strict_types=1);

use App\Actions\Applications\Templates\CreateCommercialPaygChattelMortgageApplication;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AssertsApplications;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AssertsApplications::class,
    InvokesActions::class,
)->group('Applications', 'Templates');

beforeEach(function () {
    Event::fake([
        ApplicationCreated::class,
    ]);

    $this->user = $this->resolveActor('admin');

    $this->app->bind('request', fn () => Request::create('/', 'POST', [
        'group_id' => $this->user->groups->first()->id,
        'owner_user_id' => $this->user->id,
        'template' => ApplicationType::consumerIndividual(),
    ])->setUserResolver(fn () => $this->user));

    $this->request = $this->app->get(CreateApplicationTemplateRequest::class);
});

it('creates application', function () {
    $this->invokeAction(CreateCommercialPaygChattelMortgageApplication::class, $this->request);

    /** @var Application $application */
    $application = Application::first();

    $partOne = $application->parts->get(0);

    expect($application->loan->kind_id)->toBe(Loan::individual()->value);
    expect($application->loan->finance_for_business_purposes)->toBe(YesNo::Yes->value);
    expect($application->parts)->toHaveCount(1);

    $this->assertPart(
        $application,
        $partOne,
        'loans',
        $application->loan->id,
        'people',
        $application->people->get(0)->id,
        Part::applicant(),
        1
    );

    Event::assertDispatched(ApplicationCreated::class);
});
