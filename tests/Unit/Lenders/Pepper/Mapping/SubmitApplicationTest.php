<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\SubmitApplication;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use App\Nodifi\Enum\Values\SaleType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly sets notes to lender', function () {
    $this->application->loan->update([
        'submission_comments' => 'This is submission comment to Pepper.',
    ]);

    $details = SubmitApplication::fromApplication($this->application);

    expect($details->messageToCreditAnalyst)->toBe('This is submission comment to Pepper.');
});

it('correctly sets application type', function (string $applicationType) {
    $this->application->loan->update([
        'lender' => [
            'pepper' => [
                'applicationType' => ApplicationType::$applicationType(),
            ],
        ],
    ]);

    $details = SubmitApplication::fromApplication($this->application);

    expect($details->applicationType)->toBeInstanceOf(ApplicationType::class);
    EnumAssertions::assertSameEnum(ApplicationType::$applicationType(), $details->applicationType);
})->with('applicationTypeProvider');

it('correctly sets supplier type', function (string $saleType, string $supplierType, string $expected) {
    $this->application->loan->update([
        'sale_type' => (string) SaleType::$saleType(),
    ]);

    $details = SubmitApplication::fromApplication($this->application);

    expect($details->supplierType)->toBeInstanceOf(SupplierType::class);
    EnumAssertions::assertSameEnum(SupplierType::$supplierType(), $details->supplierType);
    expect($details->supplierType->value)->toBe($expected);
})->with('supplierTypeProvider');

dataset('applicationTypeProvider', function () {
    yield 'FullDoc' => ['fullDoc'];

    yield 'FastTrack' => ['fastTrack'];
});

dataset('supplierTypeProvider', function () {
    yield 'Dealer' => ['dealer', 'assetSupplier', 'AssetSupplier'];

    yield 'Private Sale' => ['privateSale', 'privateSale', 'PrivateSale'];

    yield 'Refinance' => ['refinance', 'refinance', 'Refinance'];
});
