<?php

declare(strict_types=1);

use App\Actions\Applications\SubmitToLender;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('submits and application to lender', function () {
    $this->app->bind('request', fn () => Request::create('/', 'GET', [])->setUserResolver(fn () => $this->resolveActor('admin')));

    $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->create();

    $submit = SubmitToLender::make()->__invoke($this->app->get('request'), $application);

    expect($submit)->toBeInstanceOf(Application::class);
});
