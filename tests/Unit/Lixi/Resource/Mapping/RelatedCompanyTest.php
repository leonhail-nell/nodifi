<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Mapping');

describe(RelatedCompany::class, function () {
    it('correctly maps crm reference if present', function () {
        $company = new RelatedCompany([
            '@CRMReferenceNumber' => '91827364',
        ]);

        expect($company->toNodifi())->toMatchArray([
            'external_reference' => '91827364',
        ]);
    });

    it('correctly maps crm reference if not present', function (?string $reference) {
        $company = new RelatedCompany([
            '@CRMReferenceNumber' => $reference,
        ]);

        expect($company->toNodifi())->toMatchArray([
            'external_reference' => null,
        ]);
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['   '],
        'Null' => [null],
    ]);
});
