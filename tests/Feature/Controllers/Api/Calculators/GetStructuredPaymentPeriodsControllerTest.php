<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Controllers\CalculateStructuredPaymentsController;
use App\Calculators\StructuredPayments\Data\Responses\Period;
use App\Nodifi\Enum\Values\PaymentTerm;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe(CalculateStructuredPaymentsController::class, function () {
    it('authenticates the structured payment periods endpoint', function () {
        postJson(route('api.v2.calculators.structured-payment-periods'))
            ->assertUnauthorized();
    });

    it('returns correct periods when payment term in arrears', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.structured-payment-periods', [
            'estimatedSettlementDate' => '2024-07-30',
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'term' => 60,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->assertJsonStructure([
                    '*' => Period::structure(),
                ])
                ->toMatchSnapshot()
            );
    });

    it('returns correct periods when payment term in advance', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.calculators.structured-payment-periods', [
            'estimatedSettlementDate' => '2023-02-02',
            'paymentTerms' => PaymentTerm::inAdvance()->value,
            'term' => 20,
        ]))
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)
                ->assertJsonStructure([
                    '*' => Period::structure(),
                ])
                ->toMatchSnapshot()
            );
    });
});
