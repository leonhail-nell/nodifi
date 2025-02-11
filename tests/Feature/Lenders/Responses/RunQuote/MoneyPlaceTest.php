<?php

namespace Tests\Feature\Lenders\Responses\RunQuote;

use App\Lenders\DataTransferObjects\ActualPayment;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Responses\RunQuote;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('Lenders')]
#[Group('RunQuote')]
#[Group('RunQuoteResponses')]
class MoneyPlaceTest extends TestCase
{
    use HasPayloads;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    #[Test]
    public function it_transforms_run_quote_request_from_money_place(): void
    {
        $dto = RunQuoteResponse::fromMoneyPlace(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-money-place')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);

        $this->assertSame('Money Place', $dto->name);
        $this->assertSame('lender-logo-moneyplace', $dto->logoClass);
        $this->assertEqualsCanonicalizing([
            'Please check with lender.',
        ], $dto->supportingDocs);
        $this->assertTrue($dto->quotable);

        $this->assertInstanceOf(ActualPayment::class, $dto->actualPayment);
        $this->assertSame(0.00, $dto->actualPayment->baseRate);
        $this->assertSame(8.74, $dto->actualPayment->customerRate);
        $this->assertSame(60, $dto->actualPayment->termInMonths);
        $this->assertSame(742.56, $dto->actualPayment->monthlyPayment);
        $this->assertSame(0.00, $dto->actualPayment->commissionIncGst);
        $this->assertSame(500.00, $dto->actualPayment->bankFees);
        $this->assertSame(990.0, $dto->actualPayment->brokerFee);
        $this->assertSame(35990.00, $dto->actualPayment->naf);
        $this->assertSame(0.00, $dto->actualPayment->balloon);
        $this->assertSame(0.00, $dto->actualPayment->accountFee);
        $this->assertSame(10.18, $dto->actualPayment->comparisonRate);
    }

    #[Test]
    public function it_correctly_maps_monthly_payment(): void
    {
        $dto = RunQuoteResponse::fromMoneyPlace(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-money-place-with-integer-monthly-payment')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);
        $this->assertSame('Money Place', $dto->name);
        $this->assertTrue($dto->quotable);
        $this->assertInstanceOf(ActualPayment::class, $dto->actualPayment);

        $this->assertSame(123.0, $dto->actualPayment->monthlyPayment);
    }
}
