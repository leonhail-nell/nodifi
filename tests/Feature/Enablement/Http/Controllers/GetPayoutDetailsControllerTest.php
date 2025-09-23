<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetPayoutDetailsController;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetPayoutDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => ($this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.payout-details', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('displays the correct values', function () {
        $application = Application::factory()->withLoan([
            'payout_quote' => 1456,
            'payout_expiry' => '2025-01-01',
            'actual_payout_amount' => 800.50,
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            'actual_early_payout_date' => '2024-01-01',
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.payout-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->payoutQuote->value->toBe('1456.00')
                    ->actualPayoutAmount->value->toBe('800.50')
                    ->payoutExpiry->toBe('2025-01-01')
                    ->actualPayoutDate->toBe('2024-01-01');
            });
    });

    it('displays the early payout if its set', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            'actual_early_payout_date' => '2025-09-23',
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.payout-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->actualPayoutDate->toBe('2025-09-23');
            });
    });

    it('displays the calculated maturity/final date if early payout is not set', function () {
        $application = Application::factory()->withLoan([
            'estimated_settlement' => '2025-09-23',
            'actual_payment_frequency' => Frequency::monthly(),
            'actual_term_payments' => 60,
            'actual_payment_terms' => PaymentTerm::inAdvance(),
        ])->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
            'actual_early_payout_date' => null,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.payout-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->actualPayoutDate->toBe('2030-08-23');
            });
    });
});
