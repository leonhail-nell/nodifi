<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\SubmitApplication;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use App\Nodifi\Enum\Values\SaleType;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)->group(
    'Lenders',
    'Lenders-Mapping',
    'Lenders-Submission',
    'Lenders-Pepper',
    'Lenders-Pepper-Mapping',
);

it('resolves the notes to lender', function (?string $message, ?string $expected) {
    $this->application->loan->update([
        'submission_comments' => $message,
    ]);

    $details = SubmitApplication::fromModel($this->application);

    expect($details->messageToCreditAnalyst)->toBe($expected);
})->with([
    'filled' => ['<p>This is submission 😎comment to Pepper😎.</p>', 'This is submission comment to Pepper.'],
    'null' => [null, ''],
]);

it('resolves the supplier type', function (?string $saleType, ?string $expected) {
    $this->application->loan->update([
        'sale_type' => $saleType,
    ]);

    $details = SubmitApplication::fromModel($this->application);

    expect($details->supplierType)->toBe(SupplierType::tryFrom($expected ?: ''));
})->with([
    'dealer' => fn () => [SaleType::dealer()->value, SupplierType::assetSupplier()->value],
    'private sale' => fn () => [SaleType::privateSale()->value, SupplierType::privateSale()->value],
    'refinance' => fn () => [SaleType::refinance()->value, SupplierType::refinance()->value],
]);

it('requires the supplier type', function (?string $saleType) {
    $this->application->loan->update([
        'sale_type' => $saleType,
    ]);

    expect(fn () => SubmitApplication::fromModel($this->application))->toThrow(
        exception: InvalidArgumentException::class,
        message: 'The `supplierType` must not be null.',
    );
})->with([
    'sale and buyback' => fn () => SaleType::saleBuyback()->value,
    'garbage' => 'asdf',
    'null' => null,
]);

it('resolves the risk tier', function (?string $riskTier, ?string $expected) {
    $this->application->loan->update([
        'lender_pepper_risk_tier' => $riskTier,
    ]);

    $details = SubmitApplication::fromModel($this->application);

    expect($details->riskTier)->toBe(RiskTier::tryFrom($expected ?: ''));
})->with([
    'a' => fn () => [RiskTier::A()->value, RiskTier::A()->value],
    'b' => fn () => [RiskTier::B()->value, RiskTier::B()->value],
    'c' => fn () => [RiskTier::C()->value, RiskTier::C()->value],
    'garbage' => fn () => ['asdf', null],
    'null' => [null, null],
]);
