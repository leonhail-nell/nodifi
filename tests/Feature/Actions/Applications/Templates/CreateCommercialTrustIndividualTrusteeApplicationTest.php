<?php

declare(strict_types=1);

use App\Actions\Applications\Templates\CreateCommercialTrustIndividualTrusteeApplication;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person;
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
    $this->invokeAction(CreateCommercialTrustIndividualTrusteeApplication::class, $this->request);

    /** @var Application $application */
    $application = Application::first();

    $partOne = $application->parts->get(0);
    $partTwo = $application->parts->get(1);
    $businessOne = $application->businesses->first();
    $people = $application->people->first();

    expect($application->loan->kind_id)->toBe(Loan::trust()->value);
    expect($businessOne->kind_id)->toBe(Business::trust()->value);
    expect($people->kind_id)->toBe(Person::individual()->value);
    expect($application->loan->kind_id)->toBe(Loan::trust()->value);
    expect($application->loan->finance_for_business_purposes)->toBe(YesNo::Yes->value);
    expect($application->parts)->toHaveCount(2);

    $this->assertPart(
        $application,
        $partOne,
        'loans',
        $application->loan->id,
        'businesses',
        $application->businesses->get(0)->id,
        Part::applicant(),
        1
    );

    $this->assertPart(
        $application,
        $partTwo,
        'businesses',
        $application->businesses->first()->id,
        'people',
        $application->people->first()->id,
        Part::trustee(),
        1
    );

    Event::assertDispatched(ApplicationCreated::class);
});
