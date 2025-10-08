<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Lenders\Integrations\Pepper\Enum\ApplicationType;
use App\Models\Application\Loan;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $loan = Loan::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($loan->lender->pepper->applicationType);
});

it('can access lender field data', function () {
    $loan = Loan::factory()->make([
        'lender' => [
            'pepper' => [
                'applicationType' => ApplicationType::fullDoc(),
                'submissionRequired' => true,
            ],
        ],
    ]);

    EnumAssertions::assertSameEnum(ApplicationType::fullDoc(), $loan->lender->pepper->applicationType);

    expect($loan->lender->pepper)
        ->applicationType->toBe(ApplicationType::fullDoc())
        ->submissionRequired->toBeTrue();
});

it('can update lender field data', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'pepper' => [
                'applicationType' => ApplicationType::fullDoc(),
            ],
        ],
    ]);

    $loan->lender->pepper->applicationType = ApplicationType::fastTrack();

    EnumAssertions::assertSameEnum(ApplicationType::fastTrack(), $loan->lender->pepper->applicationType);

    $loan->save();

    tap($loan->fresh(), function (Loan $loan) {
        EnumAssertions::assertSameEnum(ApplicationType::fastTrack(), $loan->lender->pepper->applicationType);
    });
});

it('can set a lender field null', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'pepper' => [
                'applicationType' => ApplicationType::fullDoc(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);

    EnumAssertions::assertSameEnum(ApplicationType::fullDoc(), $loan->lender->pepper->applicationType);

    $loan->lender->pepper->applicationType = null;

    $this->assertNull($loan->lender->pepper->applicationType);

    $loan->save();

    $this->assertNull($loan->lender->pepper->applicationType);
});

it('can persist a lender field as null', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'pepper' => [
                'applicationType' => ApplicationType::fullDoc(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);

    $loan->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);
    $this->assertNull($loan->lender->pepper->applicationType);
});
