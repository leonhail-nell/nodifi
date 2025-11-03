<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enums\LenderSlug;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\SubmitApplication;
use App\Lenders\Integrations\Pepper\Enum\RiskTier;
use App\Lenders\Integrations\Pepper\Enum\SupplierType;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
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

it('formats the brokers reference', function () {
    $this->application->forceFill([
        'guid' => 'test-guid',
    ])->save();

    $this->application->forceFill([
        'name' => 'test-name',
    ])->saveQuietly();

    $submission = SubmitApplication::fromModel($this->application);

    expect($submission->brokersReference)->toBe('API-test-name (test-guid)');
});

it('limits the brokers reference', function () {
    $this->application->forceFill([
        'guid' => 'test-guid',
    ])->save();

    $this->application->forceFill([
        'name' => str_repeat('a', 255),
    ])->saveQuietly();

    $submission = SubmitApplication::fromModel($this->application);

    expect($submission->brokersReference)->toBe('API-'.str_repeat('a', 248).'...');
});

it('resolves the broker declaration', function () {
    $this->application->commitments()->delete();

    app(CommitToTerm::class)->__invoke(
        $this->application,
        $this->application->owner,
        $this->application->owner,
        TermSlug::PepperBrokerDeclaration001,
    );

    expect(SubmitApplication::fromModel($this->application->refresh())->brokerDeclaration)->toBeTrue();

    app(CommitToTerm::class)->__invoke(
        $this->application,
        $this->application->owner,
        $this->application->owner,
        TermSlug::PepperBrokerDeclaration001,
        false,
    );

    expect(SubmitApplication::fromModel($this->application->refresh())->brokerDeclaration)->toBeFalse();
});

it('provides the previous submission number when submission to credit is requried, and a previous successful pepper submission number exists', function () {
    $this->application->loan->update([
        'lender' => [
            'pepper' => [
                'submissionRequired' => true,
            ],
        ],
    ]);

    $this->application->lenderSubmissions()->save(LenderSubmission::factory()->active()->create([
        'lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first(),
        'external_reference' => 'test-reference',
        'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
        'created_at' => '2025-01-01',
    ]));

    $this->application->lenderSubmissions()->save(LenderSubmission::factory()->active()->create([
        'lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first(),
        'external_reference' => 'old-test-reference',
        'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
        'created_at' => '2024-12-12',
    ]));

    $this->application->lenderSubmissions()->save(LenderSubmission::factory()->active()->create([
        'lender_id' => Lender::whereSlug(LenderSlug::Plenti)->first(),
        'external_reference' => 'other-lender-reference',
        'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
        'created_at' => '2025-02-02',
    ]));

    $this->application->lenderSubmissions()->save(LenderSubmission::factory()->active()->create([
        'lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first(),
        'external_reference' => 'failed-reference',
        'status' => LenderSubmissionStatus::lenderSubmissionFailed()->value,
        'created_at' => '2025-03-03',
    ]));

    expect(SubmitApplication::fromModel($this->application->refresh())->applicationNo)->toBe('test-reference');
});

it('does not provide the submission number when submission is not required', function () {
    $this->application->loan->update([
        'lender' => [
            'pepper' => [
                'submissionRequired' => false,
            ],
        ],
    ]);

    $this->application->lenderSubmissions()->save(LenderSubmission::factory()->active()->create([
        'lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first(),
        'external_reference' => 'test-reference',
        'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
        'created_at' => '2025-01-01',
    ]));

    expect(SubmitApplication::fromModel($this->application->refresh())->applicationNo)->toBeNull();
});

it('does not provide the submission number when there is none', function () {
    $this->application->loan->update([
        'lender' => [
            'pepper' => [
                'submissionRequired' => true,
            ],
        ],
    ]);

    expect(SubmitApplication::fromModel($this->application->refresh())->applicationNo)->toBeNull();
});

it('resolves if the application requires submission', function () {
    $this->application->loan->update([
        'lender' => [
            'pepper' => [],
        ],
    ]);

    expect(SubmitApplication::fromModel($this->application->refresh())->submissionRequired)->toBeFalse();
    expect(SubmitApplication::fromModel($this->application)->toArray()['submissionRequired'])->toBeFalse();

    $this->application->loan->update([
        'lender' => [
            'pepper' => [
                'submissionRequired' => true,
            ],
        ],
    ]);

    expect(SubmitApplication::fromModel($this->application->refresh())->submissionRequired)->toBeTrue();
    expect(SubmitApplication::fromModel($this->application)->toArray()['submissionRequired'])->toBeTrue();

    $this->application->loan->update([
        'lender' => [
            'pepper' => [
                'submissionRequired' => false,
            ],
        ],
    ]);

    expect(SubmitApplication::fromModel($this->application->refresh())->submissionRequired)->toBeFalse();
    expect(SubmitApplication::fromModel($this->application)->toArray()['submissionRequired'])->toBeFalse();
});

it('resolves a single asset even if there are many', function () {
    $this->application->purchases()->saveMany(Purchase::factory()->createMany(10));

    expect(SubmitApplication::fromModel($this->application->refresh()))
        ->assets->toHaveCount(1)
        ->assets->{0}->description->toBe('2019 TESLA MODEL S TESLA MODEL S PERFORMANCE MY19 UPDATE 5D SEDAN NOT APPLICABLE 0000 ELEC 1 SP AUTOMATIC');
});
