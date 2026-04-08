<?php

declare(strict_types=1);

use App\Actions\Applications\SubmitToLender;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('submits an application to lender', function () {
    $application = Application::factory()->owned()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->create();

    $submit = app(SubmitToLender::class)->__invoke(application: $application, user: $application->owner);

    expect($submit)->toBeInstanceOf(Application::class);
});
