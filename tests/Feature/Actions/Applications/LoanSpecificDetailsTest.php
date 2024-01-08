<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\LoanSpecificDetails;
use App\Http\Requests\Pages\Applications\LoanSpecificDetailsRequest;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\User;
use Illuminate\Http\Request;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class LoanSpecificDetailsTest extends TenantedTestCase
{
    use MocksSnowflakes;

    private Lender $lender;

    private LoanSpecificDetailsRequest $request;

    private User $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = $this->resolveActor('admin');

        $this->app->bind('request', fn () => Request::create('/', 'POST', [
            'actual_lender_id' => 2,
        ])->setUserResolver(fn () => $this->user));

        $this->request = $this->app->get(LoanSpecificDetailsRequest::class);
    }

    /**
     * @test
     */
    public function it_updates_loan_specific_details(): void
    {
        $loan = Loan::factory()->consumerIndividual()->withApplication()->create();

        LoanSpecificDetails::make()->__invoke($loan->application, $this->request);

        $application = $loan->application;

        $this->assertEquals(2, $application->loan->actual_lender_id);

    }
}
