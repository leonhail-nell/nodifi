<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Mapping');

describe(RelatedPerson::class, function () {
    it('can get the related person name', function () {
        $person = new RelatedPerson([
            'PersonName' => [
                '@FirstName' => 'Michael',
                '@Surname' => 'Dyrynda',
            ],
        ]);

        expect($person->name())->toBe('Michael Dyrynda');
    });

    it('can map a related person to nodifi', function () {
        $person = new RelatedPerson([
            'DateOfBirth' => '1991-01-02',
            'Contact' => [
                '@Email' => 'related.person@nodifi.test',
                'Mobile' => [
                    '@Number' => '61498765432',
                ],
            ],
            'PersonName' => [
                '@FirstName' => 'Related',
                '@Surname' => 'Person',
            ],
        ]);

        expect($person->toNodifi())->toEqualCanonicalizing([
            'kind_id' => Person::individual()->value,
            'external_reference' => null,
            'first_name' => 'Related',
            'middle_name' => null,
            'last_name' => 'Person',
            'date_of_birth' => '1991-01-02',
            'mobile_phone' => '0498765432',
            'other_phone' => null,
            'email' => 'related.person@nodifi.test',
        ]);
    });

    it('correctly maps crm reference if present', function () {
        $person = new RelatedPerson([
            '@CRMReferenceNumber' => '1234567',
        ]);

        expect($person->toNodifi())->toMatchArray([
            'external_reference' => '1234567',
        ]);
    });

    it('correctly maps crm reference if not present', function (?string $reference) {
        $person = new RelatedPerson([
            '@CRMReferenceNumber' => $reference,
        ]);

        expect($person->toNodifi())->toMatchArray([
            'external_reference' => null,
        ]);
    })->with([
        'Empty' => [''],
        'Empty-ish' => ['   '],
        'Null' => [null],
    ]);
});
