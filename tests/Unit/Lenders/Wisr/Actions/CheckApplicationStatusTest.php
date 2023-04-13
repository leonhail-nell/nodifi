<?php

namespace Tests\Unit\Lenders\Wisr\Actions;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckLoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Enum\LoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Actions
 */
final class CheckApplicationStatusTest extends ApplicationSubmissionTest
{
    /** @test */
    public function it_handles_a_successful_application_status_check()
    {
        $this->app->config->set('services.wisr.settings.check_loan_application.timeout', 60);

        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/saving-check-application-status-response'),
                Response::HTTP_OK
            ),
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/saved-check-application-status-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->setWisrApplicationId('successful-wisr-application-id');

        $this->invokeAction(CheckLoanApplicationStatus::class);

        EnumAssertions::assertSameEnum(LoanApplicationStatus::saved(), $this->traveler->getLastResponse()->dto()->status);
    }

    /** @test */
    public function it_handles_a_failed_application_status()
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/wisr/declined-check-application-status-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->setWisrApplicationId('declined-wisr-application-id');

        $this->expectException(LoanApplicationException::class);
        $this->expectErrorMessageMatches('/^Wisr loan application was unsuccessful/');

        $this->invokeAction(CheckLoanApplicationStatus::class);
    }

    /** @test */
    public function it_handles_a_saving_application_reaching_timeout()
    {
        $this->app->config->set('services.wisr.settings.check_loan_application.timeout', 60);

        $saving = MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/saving-check-application-status-response'),
            Response::HTTP_OK
        );

        Saloon::fake([
            fn () => tap($saving, fn () => Carbon::setTestNow(Date::now()->addSeconds(59))),
            fn () => tap($saving, fn () => Carbon::setTestNow(Date::now()->addSeconds(2))),
        ]);

        $this->traveler->setWisrApplicationId('successful-wisr-application-id');

        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/^Timed out waiting/');

        $this->invokeAction(CheckLoanApplicationStatus::class);
    }
}
