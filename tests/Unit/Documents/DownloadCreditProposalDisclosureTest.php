<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Application\Lender;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    WithFaker::class,
    MocksForrest::class,
)->group('Slow', 'DocumentGeneration', 'DocumentGeneration-CreditProposalDisclosure');

it('can download a credit proposal disclosure', function () {
    $this->mockPartnerLookup('credit_proposal_disclosure', 'LMAF.070572', 'a4F9p00000bYCHgEAO', 'a482e00000044S8AAI');

    $this->withoutExceptionHandling();

    Passport::actingAs($this->resolveActor('admin'));

    $this->freezeTime();
    Date::setTestNow('2023-11-01 09:30:11');

    /** @var \App\Models\Application\Application */
    $application = Models\Application::factory()->consumerIndividual()->owned()->targetAssister()->create();
    $application->owner->update([
        'username' => 'LMAF.070572',
    ]);

    $application->owner->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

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
