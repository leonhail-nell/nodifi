<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\MotorBike;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps motor bike', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(Purchase::factory()->create([
        'kind_id' => (string) PurchaseKind::motorbikeRoadRegistered(),
        'make' => 'aut',
        'model' => 'et',
        'year_of_manufacture' => 2020,
        'odometer' => 500,
        'nvic' => 1236456,
        'payout_amount' => 1234,
    ]));

    expect(
        MotorBike::fromPurchase($this->application->purchases->first())->toArray(),
    )->toMatchSnapshot();
});
