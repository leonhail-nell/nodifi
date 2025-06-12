<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies trust applicant contact first name', function () {
    $applicant = new TrustApplicant([
        'Contact' => [
            'ContactPerson' => [
                '@FirstName' => 'Testy',
            ],
        ],
    ]);

    expect($applicant->contactFirstName())->toBe('Testy');
});

it('identifies trust applicant contact last name', function () {
    $applicant = new TrustApplicant([
        'Contact' => [
            'ContactPerson' => [
                '@Surname' => 'Test',
            ],
        ],
    ]);

    expect($applicant->contactLastName())->toBe('Test');
});

it('identifies trust applicant contact email', function () {
    $applicant = new TrustApplicant([
        'Contact' => [
            '@Email' => 'trust.applicant@nodifi.test',
        ],
    ]);

    expect($applicant->contactEmail())->toBe('trust.applicant@nodifi.test');
});

it('identifies trust applicant contact mobile', function () {
    $applicant = new TrustApplicant([
        'Contact' => [
            'OfficeMobile' => [
                '@Number' => '0498 765 432',
            ],
        ],
    ]);

    expect($applicant->contactMobile())->toBe('0498765432');
});

it('identifies trust applicant contact office', function () {
    $applicant = new TrustApplicant([
        'Contact' => [
            'OfficePhone' => [
                '@Number' => '08 8123 4567',
            ],
        ],
    ]);

    expect($applicant->contactOffice())->toBe('0881234567');
});

it('identifies trust applicant contact other', function () {
    $applicant = new TrustApplicant([
        'Contact' => [
            'OfficePhone' => [
                '@Number' => '08 8123 4567',
            ],
        ],
    ]);

    expect($applicant->contactOther())->toBe('0881234567');
});

it('identifies trust applicant contact home', function () {
    $applicant = new TrustApplicant();

    expect($applicant->contactHome())->toBeNull();
});

it('does not identify as business applicant', function () {
    expect(new TrustApplicant())->isBusiness()->toBeFalse();
});

it('does not identify as person applicant', function () {
    expect(new TrustApplicant())->isPerson()->toBeFalse();
});

it('identifies as trust applicant', function () {
    expect(new TrustApplicant())->isTrust()->toBeTrue();
});

it('identifies a trust applicant with a related person', function () {
    expect(new TrustApplicant([
        'Contact' => [
            'ContactPerson' => [
                '@x_ContactPerson' => 'def456',
            ],
        ],
    ]))
        ->hasRelatedPerson()->toBeTrue()
        ->relatedPerson()->toBe('def456');
});

it('identifies a trust applicant without a related person', function () {
    expect(new TrustApplicant([
        'Contact' => [
            'ContactPerson' => [
                '@x_ContactPerson' => null,
            ],
        ],
    ]))
        ->hasRelatedPerson()->toBeFalse()
        ->relatedPerson()->toBe('');
});
