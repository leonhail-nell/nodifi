<?php

declare(strict_types=1);

use App\DataImport\Enums\ApplicationStage;
use App\DataImport\Enums\ApplicationStatus;
use App\DataImport\Enums\LoanType;
use Tests\TestCase;

uses(TestCase::class);

describe('ApplicationStatus mapper', function () {
    it('maps friendly labels to Nodifi values', function (string $input, string $expected) {
        expect(ApplicationStatus::toNodifiValue($input))->toBe($expected);
    })->with([
        ['new', 'New'],
        ['draft', 'Draft'],
        ['submitted', 'Submitted'],
        ['approved', 'Approved'],
        ['committed', 'Committed'],
        ['closed won', 'Closed - Won'],
        ['closed lost', 'Closed - Lost'],
        ['Closed - Won', 'Closed - Won'],
        ['Closed - Lost', 'Closed - Lost'],
    ]);

    it('returns null for blank or unknown values', function () {
        expect(ApplicationStatus::toNodifiValue(null))->toBeNull();
        expect(ApplicationStatus::toNodifiValue(''))->toBeNull();
        expect(ApplicationStatus::toNodifiValue('invalid'))->toBeNull();
    });
});

describe('ApplicationStage mapper', function () {
    it('maps friendly labels to Nodifi values', function (string $input, string $expected) {
        expect(ApplicationStage::toNodifiValue($input))->toBe($expected);
    })->with([
        ['new', 'New'],
        ['closed won', 'Closed Won'],
        ['closed lost', 'Closed Lost'],
        ['Closed Won', 'Closed Won'],
        ['Closed Lost', 'Closed Lost'],
    ]);

    it('returns null for blank or unknown values', function () {
        expect(ApplicationStage::toNodifiValue(null))->toBeNull();
        expect(ApplicationStage::toNodifiValue(''))->toBeNull();
    });
});

describe('LoanType mapper', function () {
    it('maps friendly labels to Nodifi loan types', function (string $input) {
        expect(LoanType::toNodifi($input))->not->toBeNull();
    })->with([
        'asset finance',
        'Asset Finance',
        'unsecured',
        'Unsecured',
        'property finance',
        'novated lease',
    ]);

    it('returns null for blank or unknown values', function () {
        expect(LoanType::toNodifi(null))->toBeNull();
        expect(LoanType::toNodifi(''))->toBeNull();
        expect(LoanType::toNodifi('invalid'))->toBeNull();
    });
});
