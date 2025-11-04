<?php

declare(strict_types=1);
use App\Models\Application\Application;
use App\Traits\BidPDF;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    BidPDF::class,
);

describe(BidPDF::class, function () {
    it('includes commission to income net monthly amount', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->create();
        $income = $application->primaryApplicant()->incomes->first();
        $income->update([
            'net_monthly_amount' => '3644.00',
            'commission_monthly_net' => '2044.00',
        ]);

        expect(data_get(self::getIncomes($application), "Jane.{$income->id}.Amount"))->toBe('$ 5,688.00');
    });
});
