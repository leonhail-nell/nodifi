<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Purchase as LenderPurchase;
use App\Models\Application\Purchase;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $purchase = Purchase::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);
});

it('can access lender field data', function () {
    /** @var \App\Models\Application\Purchase */
    $purchase = Purchase::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'assetSellerCompany' => 'Seller Company Test',
                'assetSellerEmail' => 'test.seller@notvalidemai.com',
            ],
        ],
    ]);

    $this->assertSame('Seller Company Test', $purchase->lender->moneyPlace->assetSellerCompany);

    expect($purchase->lender->moneyPlace->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $purchase = Purchase::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'assetSellerCompany' => 'Seller Company Test',
            ],
        ],
    ]);

    $purchase->lender->moneyPlace->assetSellerCompany = 'Seller Another Company';

    $this->assertSame('Seller Another Company', $purchase->lender->moneyPlace->assetSellerCompany);

    $purchase->save();

    $this->assertSame('Seller Another Company', $purchase->fresh()->lender->moneyPlace->assetSellerCompany);
});

it('can set a lender field null', function () {
    $purchase = Purchase::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'assetSellerCompany' => 'Seller Company Test',
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderPurchase::class, $purchase->lender);

    $purchase->lender->moneyPlace->assetSellerCompany = null;

    $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);

    $purchase->save();

    $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);
});

it('can persist a lender field as null', function () {
    $purchase = Purchase::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'assetSellerCompany' => 'Seller Company Test',
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderPurchase::class, $purchase->lender);

    $purchase->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderPurchase::class, $purchase->lender);
    $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);
});
