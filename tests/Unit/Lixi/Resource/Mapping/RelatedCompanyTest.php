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

    it('identifies sole trader business structure', function () {
        $soleTrader = new RelatedCompany([
            '@BusinessStructure' => 'Sole Trader',
        ]);

        $company = new RelatedCompany([
            '@BusinessStructure' => 'Company',
        ]);

        $partnership = new RelatedCompany([
            '@BusinessStructure' => 'Partnership',
        ]);

        expect($soleTrader->isSoleTrader())->toBeTrue()
            ->and($company->isSoleTrader())->toBeFalse()
            ->and($partnership->isSoleTrader())->toBeFalse();
    });

    it('returns false for isSoleTrader when no business structure set', function () {
        $company = new RelatedCompany([]);

        expect($company->isSoleTrader())->toBeFalse();
    });

    it('maps sole trader data to Person attributes', function () {
        $soleTrader = new RelatedCompany([
            '@ABN' => '12345678901',
            '@ABNActiveFrom' => '2020-01-15',
            '@GSTRegisteredDate' => '2020-02-01',
        ]);

        $personData = $soleTrader->toNodifiAsPerson();

        expect($personData)
            ->toBeArray()
            ->toHaveKey('is_sole_trader', true)
            ->toHaveKey('abn', '12345678901')
            ->toHaveKey('abn_registration_date', '2020-01-15')
            ->toHaveKey('gst_registration_date', '2020-02-01');
    });

    it('handles missing dates gracefully when mapping to Person', function () {
        $soleTrader = new RelatedCompany([
            '@ABN' => '12345678901',
        ]);

        $personData = $soleTrader->toNodifiAsPerson();

        expect($personData)
            ->toHaveKey('is_sole_trader', true)
            ->toHaveKey('abn', '12345678901')
            ->toHaveKey('abn_registration_date', null)
            ->toHaveKey('gst_registration_date', null);
    });

    it('gets address reference from contact', function () {
        $withAddress = new RelatedCompany([
            'Contact' => [
                '@x_Address' => 'Address_123',
            ],
        ]);

        $withRegistered = new RelatedCompany([
            'Contact' => [
                '@x_RegisteredAddress' => 'Address_456',
            ],
        ]);

        $withBoth = new RelatedCompany([
            'Contact' => [
                '@x_Address' => 'Address_789',
                '@x_RegisteredAddress' => 'Address_000',
            ],
        ]);

        expect($withAddress->getAddressReference())->toBe('Address_123')
            ->and($withRegistered->getAddressReference())->toBe('Address_456')
            ->and($withBoth->getAddressReference())->toBe('Address_789');
    });
});
