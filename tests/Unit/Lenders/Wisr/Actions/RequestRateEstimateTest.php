<?php

namespace Tests\Unit\Lenders\Wisr\Actions;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\RequestRateEstimate;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Actions
 */
final class RequestRateEstimateTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_successful_rate_estimate_request(): void
    {
        Saloon::fake([
            MockResponse::make([
                'wisrApplicationId' => 'successful-wisr-application-id',
            ], Response::HTTP_ACCEPTED),
        ]);

        $this->invokeAction(RequestRateEstimate::class);

        $this->assertSame('successful-wisr-application-id', $this->traveler->getWisrApplicationId());
    }

    /** @test */
    public function it_handles_rate_estimate_request_failure(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_BAD_REQUEST),
        ]);

        $this->expectException(RateEstimateException::class);
        $this->expectExceptionMessageMatches('/Unable to start Wisr rate estimate:/');

        $this->invokeAction(RequestRateEstimate::class);
    }
}
