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
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class DownloadCreditProposalDisclosureTest extends TenantedTestCase
{
    use WithFaker;

    /** @test */
    public function it_can_download_a_credit_proposal_disclosure()
    {
        $this->withoutExceptionHandling();

        Passport::actingAs($this->resolveActor('admin'));

        $this->freezeTime();
        Date::setTestNow('2023-11-01 09:30:11');

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->consumerIndividual()->owned()->targetAssister()->create();
        $application->owner->update([
            'username' => 'LMAF.070572',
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
    }

}
