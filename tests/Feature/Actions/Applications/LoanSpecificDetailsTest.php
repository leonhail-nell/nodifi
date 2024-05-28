<?php

declare(strict_types=1);

use App\Actions\Applications\LoanSpecificDetails;
use App\Http\Requests\Pages\Applications\LoanSpecificDetailsRequest;
use App\Models\Application\Loan;
use Illuminate\Http\Request;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Applications');

beforeEach(function () {
    $this->user = $this->resolveActor('admin');

    $this->app->bind('request', fn () => Request::create('/', 'POST', [
        'actual_lender_id' => 2,
        'actual_broker_fee' => 0,
    ])->setUserResolver(fn () => $this->user));

    $this->request = $this->app->get(LoanSpecificDetailsRequest::class);
});

it('updates loan specific details', function (): void {
    $loan = Loan::factory()->consumerIndividual()->withApplication()->create();

    LoanSpecificDetails::make()->__invoke($loan->application, $this->request);

    $application = $loan->application;

    $this->assertEquals(2, $application->loan->actual_lender_id);
});

it('allows saving of 0$ origination fee', function (): void {
    $loan = Loan::factory()->consumerIndividual()->withApplication()->create(['actual_broker_fee' => 990]);

    LoanSpecificDetails::make()->__invoke($loan->application, $this->request);

    expect($loan->refresh()->actual_broker_fee)->toEqual(0);
});
