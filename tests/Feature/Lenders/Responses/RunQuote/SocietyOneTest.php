<?php

namespace Tests\Feature\Lenders\Responses\RunQuote;

use App\Lenders\DataTransferObjects\ActualPayment;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\RunQuoteResponse as SocietyOneRunQuoteResponse;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('Lenders')]
#[Group('RunQuote')]
#[Group('RunQuoteResponses')]
class SocietyOneTest extends TestCase
{
    use HasPayloads;

    #[Test]
    public function it_transforms_run_quote_request_from_society_one(): void
    {
        $dto = SocietyOneRunQuoteResponse::fromSocietyOne(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-society-one')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(SocietyOneRunQuoteResponse::class, $dto);

        $this->assertSame('Society One', $dto->name);
        $this->assertSame('lender-logo-society', $dto->logoClass);
        $this->assertEqualsCanonicalizing([
            'Please check with lender.',
        ], $dto->supportingDocs);
        $this->assertTrue($dto->quotable);

        $this->assertInstanceOf(ActualPayment::class, $dto->actualPayment);
        $this->assertSame(0.00, $dto->actualPayment->baseRate);
        $this->assertSame(11.99, $dto->actualPayment->customerRate);
        $this->assertSame(60, $dto->actualPayment->termInMonths);
        $this->assertSame(476.47, $dto->actualPayment->monthlyPayment);
        $this->assertSame(0.00, $dto->actualPayment->commissionIncGst);
        $this->assertSame(500.00, $dto->actualPayment->bankFees);
        $this->assertSame(300.00, $dto->actualPayment->brokerFee);
        $this->assertSame(16100.00, $dto->actualPayment->naf);
        $this->assertSame(0.00, $dto->actualPayment->balloon);
        $this->assertSame(0.00, $dto->actualPayment->accountFee);
        $this->assertSame(25.41, $dto->actualPayment->comparisonRate);
        $this->assertSame(0.00, $dto->actualPayment->accountFee);

        $this->assertNull($dto->variables);

        $this->assertSame([], $dto->toArray()['variables']);
    }
}
