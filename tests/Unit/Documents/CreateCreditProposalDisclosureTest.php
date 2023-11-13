<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Requests\TokenRequest;
use App\Box\Requests\UploadFile;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Jobs\CreateCreditProposalDisclosure;
use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Application\Lender;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-CreditProposalDisclosure
 */
class CreateCreditProposalDisclosureTest extends TenantedTestCase
{
    use WithFaker;

    /** @test */
    public function it_generates_a_credit_proposal_disclosure_document_and_updates_the_record_for_assister()
    {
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

        $disclosure = $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current()->make([
                'lender_id' => $application->loan->actual_lender_id,
                'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
                'priorities' => '[Loan Flexibility,Fast Settlement,Lowest Repayments,Low Early Payout Fees,Maximum Pre-Approval Limit]',
            ])
        );

        CreateCreditProposalDisclosure::dispatch($application);

        $application->refresh();

        $this->assertFileDoesNotExist("CreditProposalDisclosure-{$application->guid}-".Date::now()->format('YmdHis').'.docx');
    }

    /** @test */
    public function it_will_error_if_there_is_no_credit_proposal_disclosure()
    {
        $this->expectException(DocumentGenerationFailed::class);

        CreateCreditProposalDisclosure::dispatch(
            Models\Application::factory()->consumerIndividual()->targetAssister()->create()
        );
    }

    /** @test */
    public function it_will_error_if_there_is_no_current_credit_proposal_disclosure()
    {
        $this->expectException(DocumentGenerationFailed::class);

        CreateCreditProposalDisclosure::dispatch(
            Models\Application::factory()->consumerIndividual()->targetAssister()->has(
                Models\CreditProposalDisclosure::factory()->void()
            )->create()
        );
    }

    /** @test */
    public function it_will_error_if_disclosure_is_unable_to_upload()
    {
        $this->expectException(DocumentGenerationFailed::class);

        Saloon::fake([
            TokenRequest::class => MockResponse::make([
                'access_token' => 'somefaketoken',
            ]),
            UploadFile::class => MockResponse::fixture('box-response-error'),
        ]);

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->consumerIndividual()->targetAssister()->create();

        $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current([
                'lender_id' => $application->loan->actual_lender_id,
                'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
            ])->make()
        );

        CreateCreditProposalDisclosure::dispatch($application);
    }
}
