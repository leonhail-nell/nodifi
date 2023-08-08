<?php

namespace Tests\Unit\Lenders\MoneyPlace\Actions;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\EstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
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
        $this->assertTrue(Cache::has('moneyplace.estimate.email:vianca.aquinok@nodifi.com.au'));
        $this->assertSame('84084a63-1f60-48ac-a08f-7aa429931484', $this->traveler->getApplication()->lender->moneyPlace->estimateId);

    }

    /** @test */
    public function it_should_received_cache_when_reprocessing_estimate_offer(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/successful-failed-no-offer-customer-already-has-rate-estimate-response'),
                Response::HTTP_OK
            ),
        ]);

        Cache::add("moneyplace.estimate.email:{$this->traveler->getApplication()->primaryApplicant()->email}", 'reprocess-estimate-id');

        $this->invokeAction(EstimateOfferApplication::class);

        $this->assertSame('reprocess-estimate-id', $this->traveler->getMoneyPlaceApplicationId());
        $this->assertSame('reprocess-estimate-id', $this->traveler->getApplication()->lender->moneyPlace->estimateId);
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

    /** @test */
    public function it_will_pass_through_when_estimate_id_is_provided(): void
    {
        Saloon::fake([
            MockResponse::make(
                [],
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->getApplication()->update([
            'lender' => [
                'moneyPlace' => [
                    'estimateId' => 'pass-through-estimate-id',
                ],
            ],
        ]);

        $this->traveler->setMoneyPlaceApplicationId('pass-through-estimate-id');

        $this->invokeAction(EstimateOfferApplication::class);

        $this->assertSame('pass-through-estimate-id', $this->traveler->getMoneyPlaceApplicationId());
    }

}
