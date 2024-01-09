<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckLoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Enum\LoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles a successful application status check', function () {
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
});

it('handles a failed application status', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/declined-check-application-status-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->traveler->setWisrApplicationId('declined-wisr-application-id');

    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/^Wisr loan application was unsuccessful/');

    $this->invokeAction(CheckLoanApplicationStatus::class);
});

it('handles a saving application reaching timeout', function () {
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
});
