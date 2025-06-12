<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PreviousName;
use Illuminate\Support\Collection;
use Illuminate\Testing\Assert;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class)
    ->group('Lixi', 'Lixi-Resource');

it('can identify income for a person applicant', function () {
    $person = new PersonApplicant($this->fixture('lixi/employed-person-applicant'));

    tap($person->income(), function (Collection $income) {
        expect($income)->toHaveCount(2);

        Assert::assertArraySubset([
            [
                'incomeable_type' => 'people',
                'incomeable_id' => 'Family_5163095',
                'employer_id' => 'EmployerCompany_2948154',
                'kind_id' => '12-29',
                'employment_job_status' => 'Self-Employed - Sole-Trader',
                'start_date' => '2017-04-05',
            ],
            [
                'incomeable_type' => 'people',
                'incomeable_id' => 'Family_5163095',
                'employer_id' => 'EmployerCompany_2948153',
                'kind_id' => '12-28',
                'employment_job_status' => 'Full-Time',
                'start_date' => '2009-04-04',
            ],
        ], $income);
    });

    expect($person->isSelfEmployed())->toBeTrue();
});

it('identifies self employed employment with no income', function () {
    $person = new PersonApplicant($this->fixture('lixi/employed-person-no-self-employed-income'));

    tap($person->income(), function (Collection $income) {
        expect($income)->toHaveCount(1);

        Assert::assertArraySubset([
            [
                'incomeable_type' => 'people',
                'incomeable_id' => 'Family_5163095',
                'employer_id' => 'EmployerCompany_2948154',
                'kind_id' => '12-29',
                'employment_job_status' => 'Self-Employed - Sole-Trader',
                'start_date' => '2009-04-04',
                'gross_annual_income' => 0,
                'reporting_period' => null,
                'income_situation' => 'Current',
            ],
        ], $income);
    });

    expect($person->isSelfEmployed())->toBeTrue();
});

it('does not identify payg income as self employed', function () {
    expect(new PersonApplicant($this->fixture('lixi/employment-payg')))
        ->isSelfEmployed()->toBeFalse();
});

it('supports single previous name', function () {
    $personApplicant = new PersonApplicant([
        '@HasPreviousName' => 'Yes',
        'PreviousName' => [
            '@Surname' => 'Smith',
        ],
    ]);

    expect($personApplicant->previousName)->toBeArray();
    $this->assertContainsOnlyInstancesOf(PreviousName::class, $personApplicant->previousName);
});

it('supports multiple previous name', function () {
    $personApplicant = new PersonApplicant([
        '@HasPreviousName' => 'Yes',
        'PreviousName' => [
            [
                '@Surname' => 'Smith',
            ],
            [
                '@Surname' => 'Saget',
            ],
        ],
    ]);

    expect($personApplicant->previousName)->toBeArray();
    $this->assertContainsOnlyInstancesOf(PreviousName::class, $personApplicant->previousName);
});

it('supports no previous name', function () {
    $personApplicant = new PersonApplicant([
        '@HasPreviousName' => 'No',
    ]);

    expect($personApplicant->previousName)->toBeNull();
});

it('identifies person applicant contact first name', function () {
    $applicant = new PersonApplicant([
        'PersonName' => [
            '@FirstName' => 'Testy',
        ],
    ]);

    expect($applicant->contactFirstName())->toBe('Testy');
});

it('identifies person applicant contact last name', function () {
    $applicant = new PersonApplicant([
        'PersonName' => [
            '@Surname' => 'Test',
        ],
    ]);

    expect($applicant->contactLastName())->toBe('Test');
});

it('identifies person applicant contact email', function () {
    $applicant = new PersonApplicant([
        'Contact' => [
            'EmailAddress' => [
                [
                    '@Email' => 'person.applicant@nodifi.test',
                ],
            ],
        ],
    ]);

    expect($applicant->contactEmail())->toBe('person.applicant@nodifi.test');
});

it('identifies person applicant contact mobile', function () {
    $applicant = new PersonApplicant([
        'Contact' => [
            'Mobile' => [
                '@Number' => '0498 765 432',
            ],
        ],
    ]);

    expect($applicant->contactMobile())->toBe('0498765432');
});

it('identifies person applicant contact office', function () {
    $applicant = new PersonApplicant([
        'Contact' => [
            'WorkPhone' => [
                '@Number' => '08 8123 4567',
            ],
        ],
    ]);

    expect($applicant->contactOffice())->toBe('0881234567');
});

it('identifies person applicant contact home', function () {
    $applicant = new PersonApplicant([
        'Contact' => [
            'HomePhone' => [
                '@Number' => '08 8765 4321',
            ],
        ],
    ]);

    expect($applicant->contactHome())->toBe('0887654321');
});

it('identifies person applicant contact other', function () {
    $applicant = new PersonApplicant([
        'Contact' => [
            'HomePhone' => [
                '@Number' => '08 8765 4321',
            ],
        ],
    ]);

    expect($applicant->contactOther())->toBe('0887654321');
});

it('does not identify as business applicant', function () {
    expect(new PersonApplicant())->isBusiness()->toBeFalse();
});

it('does not identify as trust applicant', function () {
    expect(new PersonApplicant())->isTrust()->toBeFalse();
});

it('identifies as person applicant', function () {
    expect(new PersonApplicant())->isPerson()->toBeTrue();
});

it('identifies a person applicant does not have a related person', function () {
    expect(new PersonApplicant())
        ->hasRelatedPerson()->toBeFalse()
        ->relatedPerson()->toBe('');
});
