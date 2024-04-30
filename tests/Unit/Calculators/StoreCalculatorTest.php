<?php

declare(strict_types=1);

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Requests\StoreCalculatorRequest;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(StoreCalculatorAction::class, function () {
    it('creates default input and analysis for financial scorecards', function () {
        $application = Application::factory()->create();

        $calculator = (new StoreCalculatorAction)->__invoke(
            StoreCalculatorRequest::create('', parameters: [
                'type' => CalculatorType::FinancialScorecard->value,
            ]),
            $application
        );

        expect($calculator->analysis)->not->toBeNull();
        expect($calculator->input)->not->toBeNull();
    });
});
