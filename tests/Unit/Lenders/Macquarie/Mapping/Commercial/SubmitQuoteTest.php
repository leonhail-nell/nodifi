<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Commercial;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class SubmitQuoteTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_quote(): void
    {
        $this->assertMatchesJsonSnapshot(SubmitQuote::fromLoan($this->application->loan)->toArray());
    }

    /** @test */
    public function it_includes_effective_rate_for_commercial_app(): void
    {
        $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

        $this->assertSame(FinanceType::chattelMortgage(), FinanceType::fromNodifi($this->application->calculation->application_type));
        $this->assertArrayHasKey('effective_rate', $quote);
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
        $this->application->purchases->first()->update([
            'nvic' => $nvic,
        ]);

        $this->assertSame($expected, (string) SubmitQuote::fromLoan($this->application->loan)->toArray()['asset_known']);
    }

    /** @test */
    public function it_correctly_set_property_ownership(): void
    {
        $this->assertNotEmpty($this->application->assets->first->isProperty()->toArray());

        $this->assertSame((string) YesNo::yes(), SubmitQuote::fromLoan($this->application->loan)->toArray()['property_ownership']);
    }

    /** @test */
    public function it_correctly_set_property_ownership_if_no_assets(): void
    {
        $this->application->assets()->delete();

        $this->assertSame((string) YesNo::no(), SubmitQuote::fromLoan($this->application->loan)->toArray()['property_ownership']);
    }

    public function nvicProvider(): array
    {
        return [
            'nvic is not empty' => ['0DCN23', (string) YesNo::yes()],
            'nvic is empty' => ['', (string) YesNo::no()],
            'nvic is empty-ish' => ['  ', (string) YesNo::no()],
            'nvic is null' => [null, (string) YesNo::no()],
        ];
    }
}
