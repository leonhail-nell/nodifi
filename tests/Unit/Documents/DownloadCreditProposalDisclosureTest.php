<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Application\Lender;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\MyCRM\Requests\Brokers\GetBrokerTopLendersRequest;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksForrest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    WithFaker::class,
    MocksForrest::class,
)->group('Slow', 'DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('can download a credit proposal disclosure', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
        GetBrokerTopLendersRequest::class => MockResponse::fixture('mycrm/nodifi/top_lenders'),
    ]);

    Passport::actingAs($this->resolveActor('admin'));

    $this->freezeTime();
    Date::setTestNow('2023-11-01 09:30:11');

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->consumerIndividual()->owned()->targetAssister()->create();
    $owner = $application->owner;
    $owner->update([
        'username' => 'LMAF.070572',
        'mycrm_id' => '123456',
    ]);

    $application->owner->defaultGroup()->associate($group = $application->group);
    $owner->groups()->attach($group);

    $application->loan->forceFill([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper)->value('id'),
    ])->save();

    $application->creditProposalDisclosures()->save(
        Models\CreditProposalDisclosure::factory()->current()->make([
            'lender_id' => $application->loan->actual_lender_id,
            'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
            'priorities' => '[Loan Flexibility,Fast Settlement,Lowest Repayments,Low Early Payout Fees,Maximum Pre-Approval Limit]',
        ])
    );

    $this->post(route('applications.credit-proposal-disclosures.generate', $application))
        ->assertOk()
        ->assertDownload();
});
