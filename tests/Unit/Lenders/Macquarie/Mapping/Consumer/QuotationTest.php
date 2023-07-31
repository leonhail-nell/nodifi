<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Consumer;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Quotation;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class QuotationTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_quotation(): void
    {
        $this->assertMatchesJsonSnapshot(Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray());
    }

    /** @test */
    public function it_should_return_asset_cost_greater_than_zero(): void
    {
        $quotation = Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray();

        $this->assertGreaterThan(0, $quotation['asset_cost']);
    }

    /**
     * @test
     *
     * @dataProvider nvicProvider
     */
    public function it_maps_asset_known_correctly(
        ?string $nvic,
        string $expected
    ): void {
        $this->application->purchases->first()->update(
            [
                'nvic' => $nvic,
            ]
        );

        $this->assertSame($expected, (string) Quotation::fromLoanQuote($this->application->loan, $this->quoteResponse())->toArray()['asset_known']);
    }

    public function nvicProvider(): array
    {
        return [
            'nvic is not empty' => ['0DCN23', (string) YesNo::yes()],
            'nvic not empty' => ['', (string) YesNo::no()],
            'nvic is null' => [null, (string) YesNo::no()],
        ];
    }

}
