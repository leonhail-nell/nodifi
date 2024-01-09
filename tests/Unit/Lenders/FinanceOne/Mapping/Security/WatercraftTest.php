<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\Watercraft;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps watercraft', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(Purchase::factory()->create([
        'kind_id' => (string) PurchaseKind::jetski(),
        'make' => 'aut',
        'model' => 'et',
        'year_of_manufacture' => 2020,
        'hin' => 'sunt',
        'payout_amount' => 100,
    ]));

    expect(
        Watercraft::fromPurchase($this->application->purchases->first())->toArray(),
    )->toMatchSnapshot();
});
