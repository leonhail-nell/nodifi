<?php

namespace Tests\Feature\Lenders\Responses\RunQuote;

use App\Nodifi\Lenders\DataTransferObjects\RunQuote\ActualPayment;
use App\Nodifi\Lenders\DataTransferObjects\RunQuote\NowFinance;
use App\Nodifi\Lenders\DataTransferObjects\RunQuote\Variables;
use App\Nodifi\Lenders\DataTransferObjects\RunQuoteResponse;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group Lenders
 * @group RunQuote
 * @group RunQuoteResponses
 */
class NowFinanceTest extends TestCase
{
    use HasPayloads;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    /** @test */
    public function it_transforms_run_quote_request_from_now_finance()
    {
        $dto = RunQuoteResponse::fromNowFinance(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-now-finance')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(NowFinance::class, $dto);

        $this->assertSame('Now Finance', $dto->name);
        $this->assertSame('lender-logo-nowfinance', $dto->logoClass);
        $this->assertEqualsCanonicalizing([
            'Please check with lender.',
        ], $dto->supportingDocs);
        $this->assertTrue($dto->quotable);

        $this->assertInstanceOf(ActualPayment::class, $dto->actualPayment);
        $this->assertSame(0.00, $dto->actualPayment->baseRate);
        $this->assertSame(6.75, $dto->actualPayment->customerRate);
        $this->assertSame(84, $dto->actualPayment->termInMonths);
        $this->assertSame(298.89, $dto->actualPayment->monthlyPayment);
        $this->assertSame(0.00, $dto->actualPayment->commissionIncGst);
        $this->assertSame(0.00, $dto->actualPayment->bankFees);
        $this->assertSame(0.00, $dto->actualPayment->brokerFee);
        $this->assertSame(20000.00, $dto->actualPayment->naf);
        $this->assertSame(0.00, $dto->actualPayment->balloon);
        $this->assertSame(0.00, $dto->actualPayment->accountFee);
        $this->assertSame(6.75, $dto->actualPayment->comparisonRate);

        $this->assertInstanceOf(Variables::class, $dto->variables);
        $this->assertSame(0.00, $dto->variables->monthlyAccountFee);
        $this->assertSame(0.00, $dto->variables->setupRiskFee);
    }
}
