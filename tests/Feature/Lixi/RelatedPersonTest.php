<?php

declare(strict_types=1);

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Lixi');

describe(RelatedPerson::class, function () {
    it('persists external reference when present', function () {
        $person = new RelatedPerson([
            '@CRMReferenceNumber' => '91827364',
        ]);

        expect(Business::create($person->toNodifi()))
            ->external_reference->toBe('91827364');
    });

    it('omits external reference when not present', function (?string $reference) {
        $person = new RelatedPerson([
            '@CRMReferenceNumber' => $reference,
        ]);

        expect(Business::create($person->toNodifi()))
            ->external_reference->toBeNull();
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['    '],
        'Null' => [null],
    ]);
});
