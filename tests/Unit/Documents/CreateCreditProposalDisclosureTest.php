<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Box\DataTransferObjects\SignRequest;
use App\Box\Requests\TokenRequest;
use App\Box\Requests\UploadFile;
use App\Documents\DataTransferObjects\Loan;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Jobs\CreateCreditProposalDisclosure;
use App\Models\Application as Models;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Date;
use Mockery\MockInterface;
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

        /** @var \App\Models\Application\Application */
        $application = Models\Application::factory()->consumerIndividual()->targetAssister()->create();

        $disclosure = $application->creditProposalDisclosures()->save(
            Models\CreditProposalDisclosure::factory()->current([
                'lender_id' => $application->loan->actual_lender_id,
                'fingerprint' => Loan::fromLoan($application->loan)->fingerprint(),
            ])->make()
        );

        $signRequest = new SignRequest(
            id: $this->faker->uuid,
            url: $this->faker->url,
            status: 'successful'
        );

        $this->mock(Box::class, function (MockInterface $mock) use ($application, $signRequest) {
            $mock->shouldReceive('uploadFromContent')->withSomeOfArgs("CreditProposalDisclosure-{$application->guid}.docx")->once()->andReturn(new File([
                'id' => 'cpdd-file-id',
                'name' => "CreditProposalDisclosure-{$application->guid}.docx",
            ]));
            $mock->shouldReceive('createSignRequest')->withSomeOfArgs('assetsupport@loanmarket.com.au', ['cpdd-file-id'])->once()->andReturn($signRequest);
        });

        CreateCreditProposalDisclosure::dispatch($application);

        $application->refresh();

        $this->assertSame($signRequest->id, $application->creditProposalDisclosure->document_id);
        $this->assertSame($signRequest->url, $application->creditProposalDisclosure->url);

        $this->assertSame($application->creditProposalDisclosure->sent_at->toDateTimeString(), Date::now()->toDateTimeString());

        $this->assertFileDoesNotExist("CreditProposalDisclosure->{$application->id}.docx");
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
