<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Part;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Part::class, function () {
    it('saves part metadata', function () {
        $part = Part::factory()->create();

        expect($part->metadata)
            ->purpose->toBe('')
            ->consolidatedGroupName->toBe('');

        $part->update([
            'metadata->purpose' => 'I think, therefore I am.',
        ]);

        expect($part->metadata)
            ->purpose->toBe('I think, therefore I am.')
            ->consolidatedGroupName->toBe('');

        $part->update([
            'metadata->consolidatedGroupName' => 'The Complete Works of William Shakespear',
        ]);

        expect($part->metadata)
            ->purpose->toBe('I think, therefore I am.')
            ->consolidatedGroupName->toBe('The Complete Works of William Shakespear');

        $part->update([
            'metadata' => [],
        ]);

        expect($part->metadata)
            ->purpose->toBe('I think, therefore I am.')
            ->consolidatedGroupName->toBe('The Complete Works of William Shakespear');

        $part->update([
            'metadata->purpose' => '',
            'metadata->consolidatedGroupName' => '',
        ]);

        expect($part->metadata)
            ->purpose->toBe('')
            ->consolidatedGroupName->toBe('');
    });

    it('identifies a guarantor part', function () {
        $part = Part::factory()->guarantor()->create();

        expect($part->isGuarantor())->toBe(true);
    });

    it('identifies a non guarantor part', function () {
        $part = Part::factory()->director()->create();

        expect($part->isNotGuarantor())->toBe(true);
    });

    it('identifies a non borrowing spouse part', function () {
        $part = Part::factory()->nonBorrowingSpouse()->create();

        expect($part->isNonBorrowingSpouse())->toBe(true);
    });
});
