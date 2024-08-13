<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson\Contact;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Mapping');

it('resolves the preferred contact number', function (string $preferredContact, string $number) {
    $contact = new Contact([
        $preferredContact => [
            'number' => $number,
        ],
        'preferredContact' => $preferredContact,
    ]);

    expect($contact->number())->toBe($number);
})->with('preferredContactProvider');

it('falls back to when preferred contact is email', function (string $alternativeContact, string $number) {
    $contact = new Contact([
        'email' => 'test@nodifi.test',
        'preferredContact' => 'email',
        $alternativeContact => [
            'number' => $number,
        ],
    ]);

    expect($contact->number())->toBe($number);
})->with('preferredContactProvider');

it('handles no contact details present', function () {
    $contact = new Contact([
        'email' => 'test@nodifi.test',
        'preferredContact' => 'email',
    ]);

    expect($contact->number())->toBeNull();
});

dataset('preferredContactProvider', function () {
    yield 'Mobile' => ['mobile', '0498765432'];

    yield 'Work' => ['workPhone', '0881234567'];

    yield 'Home' => ['homePhone', '0887654321'];
});
