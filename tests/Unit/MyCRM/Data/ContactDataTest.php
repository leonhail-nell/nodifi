<?php

declare(strict_types=1);

use App\MyCRM\Data\Contacts\ContactResultData;
use App\MyCRM\Enums\ContactType;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe(ContactResultData::class, function () {
    it('can resolve contact data from a person', function () {
        expect(ContactResultData::fromArray([
            'personId' => 123456,
            'name' => 'Testy Test',
        ]))
            ->id->toBe(123456)
            ->name->toBe('Testy Test')
            ->type->toBe(ContactType::Person);
    });

    it('can resolve contact data from an entity', function () {
        expect(ContactResultData::fromArray([
            'entityId' => 2345,
            'name' => 'Testy Test, Inc.',
        ]))
            ->id->toBe(2345)
            ->name->toBe('Testy Test, Inc.')
            ->type->toBe(ContactType::Entity);
    });
});
