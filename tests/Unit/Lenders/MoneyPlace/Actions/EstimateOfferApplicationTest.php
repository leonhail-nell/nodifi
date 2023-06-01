<?php

namespace Tests\Unit\Lenders\MoneyPlace\Actions;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\EstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-MoneyPlace
 * @group Lenders-MoneyPlace-Actions
 */
final class EstimateOfferApplicationTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_successful_estimate_offer_application(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/successful-estimate-offer-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->invokeAction(EstimateOfferApplication::class);

        $this->assertSame('84084a63-1f60-48ac-a08f-7aa429931484', $this->traveler->getMoneyPlaceApplicationId());
    }

    /** @test */
    public function it_handles_no_offer(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/successful-failed-no-offer-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->expectException(EstimateOfferException::class);
        $this->expectExceptionMessageMatches('/Money Place no offer/');

        $this->invokeAction(EstimateOfferApplication::class);
    }

    /** @test */
    public function it_handles_a_failed_estimate_offer(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/failed-validation-error-estimate-offer-response'),
                Response::HTTP_BAD_REQUEST
            ),
        ]);

        $this->expectException(EstimateOfferException::class);
        $this->expectExceptionMessageMatches('/Unable to estimate Money Place offer/');

        $this->invokeAction(EstimateOfferApplication::class);
    }
}
