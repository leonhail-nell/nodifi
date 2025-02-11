<?php

namespace Tests\Feature\Lenders\Responses\RunQuote;

use App\Lenders\DataTransferObjects\ActualPayment;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\DataTransferObjects\Variables;
use App\Lenders\Integrations\Plenti\DataTransferObjects\RunQuote;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('Lenders')]
#[Group('RunQuote')]
#[Group('RunQuoteResponses')]
class PlentiTest extends TestCase
{
    use HasPayloads;

    public static function transformsRunQuoteRequestFromPlentiProvider(): iterable
    {
        yield [
            'payloads/lender-integrations/requests/run-quote-request-response-plenti',
            48,
            [
                'baseRate' => 22.79,
                'customerRate' => 22.79,
                'termInMonths' => 48,
                'monthlyPayment' => 1012.04,
                'commissionIncGst' => 600.00,
                'bankFees' => 699.00,
                'brokerFee' => 990.00,
                'naf' => 31689.00,
                'balloon' => 0.00,
                'accountFee' => 0.00,
                'comparisonRate' => 22.79,
                'monthlyAccountFee' => 0.00,
                'setupRiskFee' => 0.00,
                'ppsr' => 0.00,
            ],
        ];

        yield [
            'payloads/lender-integrations/requests/run-quote-request-response-plenti',
            84,
            [
                'baseRate' => 23.29,
                'customerRate' => 23.29,
                'termInMonths' => 84,
                'monthlyPayment' => 767.78,
                'commissionIncGst' => 600.00,
                'bankFees' => 699.00,
                'brokerFee' => 990.00,
                'naf' => 31689.00,
                'balloon' => 0.00,
                'accountFee' => 0.00,
                'comparisonRate' => 23.29,
                'monthlyAccountFee' => 0.00,
                'setupRiskFee' => 0.00,
                'ppsr' => 0.00,
            ],
        ];
    }

    public static function lessThanOneRatePlentiProvider(): iterable
    {
        yield '<= 1 base rate' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-low-base-rate'];

        yield '<= 1 customer rate' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-low-annual-rate'];

        yield 'No product quotes' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-no-product-quotes'];

        yield 'No base rate' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-no-base-rate'];

        yield 'No customer rate' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-no-annual-rate'];

        yield 'Null base rate' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-null-base-rate'];

        yield 'Null customer rate' => ['payloads/lender-integrations/requests/run-quote-request-response-plenti-with-null-annual-rate'];
    }

    #[DataProvider('transformsRunQuoteRequestFromPlentiProvider')]
    #[Test]
    public function it_transforms_run_quote_request_from_plenti($fixture, $term, $expected): void
    {
        $dto = RunQuoteResponse::fromPlenti($this->fixture($fixture), [
            'term' => $term,
        ]);

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);

        $this->assertSame('Plenti', $dto->name);
        $this->assertSame('lender-logo-plenti', $dto->logoClass);
        $this->assertEqualsCanonicalizing([
            'Please check with lender.',
        ], $dto->supportingDocs);
        $this->assertTrue($dto->quotable);

        $this->assertInstanceOf(ActualPayment::class, $dto->actualPayment);
        $this->assertEquals($expected['baseRate'], $dto->actualPayment->baseRate);
        $this->assertEquals($expected['customerRate'], $dto->actualPayment->customerRate);
        $this->assertEquals($expected['termInMonths'], $dto->actualPayment->termInMonths);
        $this->assertEquals($expected['monthlyPayment'], $dto->actualPayment->monthlyPayment);
        $this->assertEquals($expected['commissionIncGst'], $dto->actualPayment->commissionIncGst);
        $this->assertEquals($expected['bankFees'], $dto->actualPayment->bankFees);
        $this->assertEquals($expected['brokerFee'], $dto->actualPayment->brokerFee);
        $this->assertEquals($expected['naf'], $dto->actualPayment->naf);
        $this->assertEquals($expected['balloon'], $dto->actualPayment->balloon);
        $this->assertEquals($expected['accountFee'], $dto->actualPayment->accountFee);
        $this->assertEquals($expected['comparisonRate'], $dto->actualPayment->comparisonRate);

        $this->assertInstanceOf(Variables::class, $dto->variables);
        $this->assertEquals($expected['monthlyAccountFee'], $dto->variables->monthlyAccountFee);
        $this->assertEquals($expected['setupRiskFee'], $dto->variables->setupRiskFee);
        $this->assertEquals($expected['ppsr'], $dto->variables->ppsr);
    }

    #[Test]
    public function it_transforms_run_quote_request_from_plenti_with_bad_term(): void
    {
        $dto = RunQuoteResponse::fromPlenti(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-plenti'), [
                'term' => 1,
            ]
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);
        $this->assertNull($dto->actualPayment);
        $this->assertFalse($dto->quotable);
    }

    #[Test]
    public function it_transforms_run_quote_request_from_plenti_with_missing_term(): void
    {
        $dto = RunQuoteResponse::fromPlenti(
            $this->fixture('payloads/lender-integrations/requests/run-quote-request-response-plenti')
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);
        $this->assertNull($dto->actualPayment);
        $this->assertFalse($dto->quotable);
    }

    #[DataProvider('lessThanOneRatePlentiProvider')]
    #[Test]
    public function it_transforms_run_quote_request_from_plenti_but_returns_not_quotable(
        string $fixture,
    ): void {
        $dto = RunQuoteResponse::fromPlenti(
            $this->fixture($fixture)
        );

        $this->assertInstanceOf(RunQuoteResponse::class, $dto);
        $this->assertInstanceOf(RunQuote::class, $dto);
        $this->assertFalse($dto->quotable);
    }
}
