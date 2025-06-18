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

    it('maps abn and gst dates when set', function () {
        $company = new RelatedCompany([
            '@ABNActiveFrom' => '2000-07-01',
            '@GSTRegisteredDate' => '2000-08-01',
        ]);

        expect($company->toNodifi())
            ->{'date_registered_abn'}->toBe('2000-07-01')
            ->{'date_registered_gst'}->toBe('2000-08-01');
    });
});
