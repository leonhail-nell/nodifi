<?php

declare(strict_types=1);

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Lixi');

describe(RelatedCompany::class, function () {
    it('persists external reference when present', function () {
        $company = new RelatedCompany([
            '@CRMReferenceNumber' => '91827364',
        ]);

        expect(Business::create($company->toNodifi()))
            ->external_reference->toBe('91827364');
    });

    it('omits external reference when not present', function (?string $reference) {
        $company = new RelatedCompany([
            '@CRMReferenceNumber' => $reference,
        ]);

        expect(Business::create($company->toNodifi()))
            ->external_reference->toBeNull();
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['    '],
        'Null' => [null],
    ]);
});
