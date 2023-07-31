<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Consumer;

use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission\AuthenticateApplication;
use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission\SubmitQuote as SubmitQuoteAction;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\Macquarie\Enum\FinanceType;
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
final class SubmitQuoteTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_quote(): void
    {
        $this->assertMatchesJsonSnapshot(SubmitQuote::fromLoan($this->application->loan)->toArray());
    }

    /** @test */
    public function it_correctly_map_the_asset(): void
    {
        $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

        $this->assertArrayHasKey('assets', $quote);
        $this->assertEqualsCanonicalizing([
            'year_of_manufacture' => '2021',
            'nvic' => '0DCN23',
            'odometer_reading' => '5000',
        ], $quote['assets'][0]);
    }

    /** @test */
    public function it_correctly_map_the_asset_with_null_values(): void
    {
        $this->application->purchases->first()->update([
            'nvic' => null,
            'odometer' => null,
        ]);

        $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

        $this->assertNull($this->application->loan->nvic);
        $this->assertNull($this->application->loan->odometer);

        $this->assertArrayHasKey('assets', $quote);

        $this->assertEqualsCanonicalizing([
            'year_of_manufacture' => '2021',
            'nvic' => null,
            'odometer_reading' => null,
        ], $quote['assets'][0]);
    }

    /** @test */
    public function it_handles_successful_submit_quote(): void
    {
        $this->invokeAction(AuthenticateApplication::class);
        $this->invokeAction(SubmitQuoteAction::class);

        $response = $this->traveler->getMacquarieQuote()->toArray();

        $this->assertIsArray($response);
        $this->assertNotEmpty($response);
        $this->assertArrayHasKey('gross_payment', $response);
    }

    /** @test */
    public function it_does_not_send_effective_rate_if_consumer_app(): void
    {
        $quote = SubmitQuote::fromLoan($this->application->loan)->toArray();

        $this->assertSame(FinanceType::consumerLoan(), FinanceType::fromNodifi($this->application->calculation->application_type));
        $this->assertArrayNotHasKey('effective_rate', $quote);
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
