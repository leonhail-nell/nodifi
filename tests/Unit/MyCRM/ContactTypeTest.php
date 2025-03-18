<?php

declare(strict_types=1);

use App\MyCRM\Enums\ContactType;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe(ContactType::class, function () {
    it('resolves a contact type from a person', function () {
        expect(ContactType::fromContact([
            'personId' => 123456,
            'name' => 'Testy Test',
        ]))->toBe(ContactType::Person);
    });

    it('resolves a contact type from an entity', function () {
        expect(ContactType::fromContact([
            'entityId' => 2345,
            'name' => 'Testy Test, Inc.',
        ]))->toBe(ContactType::Entity);
    });
});
