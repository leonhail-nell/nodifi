<?php

declare(strict_types=1);

use App\Actions\Applications\SubmitToAssister;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('submits an application to assister', function () {
    $this->app->bind('request', fn () => Request::create('/', 'GET', [])->setUserResolver(fn () => $this->resolveActor('user')));

    $application = Application::factory()->consumerIndividual()->withFlowStatuses()->create();

    $submit = SubmitToAssister::make()->__invoke($application);

    expect($submit)->toBeInstanceOf(Application::class);
});

it('throws an exception if the application has no flow status', function () {
    $this->expectException(ApplicationException::class);
    $this->expectExceptionCode(5);

    $application = Application::factory()->consumerIndividual()->create();

    SubmitToAssister::make()->__invoke($application);
});
