<?php

declare(strict_types=1);

use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Mapping');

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
        'first_name' => 'Related',
        'middle_name' => null,
        'last_name' => 'Person',
        'mobile_phone' => '0498765432',
        'other_phone' => null,
        'email' => 'related.person@nodifi.test',
    ]);
});
