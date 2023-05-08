<?php

namespace Tests\Unit\Lenders\Wisr\Actions;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckRateEstimateStatus;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Actions
 */
final class CheckRateEstimateTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_a_successful_rate_estimate_status_check(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/successful-check-rate-estimate-response'),
                Response::HTTP_ACCEPTED
            ),
        ]);

        $this->traveler->setWisrApplicationId('successful-wisr-application-id');

        $this->invokeAction(CheckRateEstimateStatus::class);

        $this->assertSame('030e25ad-0873-4981-9a72-da2f194e21db', $this->traveler->getWisrOfferId());
    }

    /** @test */
    public function it_handles_a_pending_rate_estimate_reaching_timeout(): void
    {
        Carbon::setTestNow('2023-02-10 12:36:00');

        $pending = MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/pending-check-rate-estimate-response'),
            Response::HTTP_OK
        );

        Saloon::fake([
            fn () => tap($pending, fn () => Carbon::setTestNow(Date::now()->addSeconds(59))),
            fn () => tap($pending, fn () => Carbon::setTestNow(Date::now()->addSeconds(2))),
        ]);

        $this->traveler->setWisrApplicationId('pending-wisr-application-id');

        $this->expectException(RateEstimateException::class);
        $this->expectExceptionMessageMatches('/^Timed out waiting/');

        $this->invokeAction(CheckRateEstimateStatus::class);
    }

    /** @test */
    public function it_handles_no_record_rate_estimate(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/no-record-check-rate-estimate-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->setWisrApplicationId('no-record-wisr-application-id');

        $this->invokeAction(CheckRateEstimateStatus::class);

        $this->assertSame('90bd0c38-e5a9-411d-bff1-6513ddb4b5e9', $this->traveler->getWisrOfferId());
    }

    /** @test */
    public function it_handles_declined_rate_estimate(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/declined-check-rate-estimate-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->setWisrApplicationId('declined-wisr-application-id');

        $this->expectException(RateEstimateException::class);
        $this->expectExceptionMessageMatches('/Wisr rate estimate request was not successful/');

        $this->invokeAction(CheckRateEstimateStatus::class);
    }

    /** @test */
    public function it_handles_missing_wisr_application_id(): void
    {
        $this->expectException(RateEstimateException::class);
        $this->expectExceptionMessageMatches('/`wisrApplicationId` is blank/');

        $this->traveler->setWisrApplicationId('');

        $this->invokeAction(CheckRateEstimateStatus::class);
    }

    /** @test */
    public function it_handles_not_found_for_check_rate_estimate_status(): void
    {
        Saloon::fake([
            MockResponse::make(status: Response::HTTP_NOT_FOUND),
            MockResponse::make(status: Response::HTTP_NOT_FOUND),
            MockResponse::make(status: Response::HTTP_NOT_FOUND),
        ]);

        $this->traveler->setWisrApplicationId('wisr-application-not-found');

        $this->expectException(RateEstimateException::class);
        $this->expectExceptionMessageMatches('/Wisr application not yet ready/');

        $this->invokeAction(CheckRateEstimateStatus::class);
    }

    /** @test */
    public function it_handles_not_found_for_check_rate_estimate_status_then_success(): void
    {
        Saloon::fake([
            // Initial request to rate estimate status returns not found
            MockResponse::make(status: Response::HTTP_NOT_FOUND),

            // Subsequent request is successful
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/successful-check-rate-estimate-response'),
                Response::HTTP_ACCEPTED
            ),
        ]);

        $this->traveler->setWisrApplicationId('successful-wisr-application-id');

        $this->invokeAction(CheckRateEstimateStatus::class);

        $this->assertSame('030e25ad-0873-4981-9a72-da2f194e21db', $this->traveler->getWisrOfferId());
    }
}
