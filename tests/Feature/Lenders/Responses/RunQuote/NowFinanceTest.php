<?php

namespace Tests\Feature\Lenders\Responses\RunQuote;

use App\Lenders\DataTransferObjects\ActualPayment;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\DataTransferObjects\Variables;
use App\Lenders\Integrations\NowFinance\DataTransferObjects\RunQuote;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('Lenders')]
#[Group('RunQuote')]
#[Group('RunQuoteResponses')]
class NowFinanceTest extends TestCase
{
    use HasPayloads;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    #[Test]
    public function it_transforms_run_quote_request_from_now_finance(): void
    {
        $dto = RunQuoteResponse::fromNowFinance(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-now-finance')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);

        $this->assertSame('Now Finance', $dto->name);
        $this->assertSame('lender-logo-now-finance', $dto->logoClass);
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

    #[Test]
    public function it_correctly_maps_monthly_payment(): void
    {
        $dto = RunQuoteResponse::fromNowFinance(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-now-finance-with-integer-monthly-payment')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);
        $this->assertSame('Now Finance', $dto->name);
        $this->assertTrue($dto->quotable);

        $this->assertInstanceOf(ActualPayment::class, $dto->actualPayment);
        $this->assertSame(456.0, $dto->actualPayment->monthlyPayment);
    }
}
