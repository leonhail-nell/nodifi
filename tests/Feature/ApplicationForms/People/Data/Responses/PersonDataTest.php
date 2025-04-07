<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Models\Application\Person;
use BadMethodCallException;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class
)->group('ApplicationForms');

beforeAll(fn () => Date::setTestNow('2023-11-27'));

describe('person data transfer object', function () {
    it('can be created from many types of person', function (callable $createPerson) {
        expect(PersonData::from($createPerson()))->toBeInstanceOf(PersonData::class);
    })->with('people');

    it('explodes when an inaccurate enum value is encountered', function () {
        PersonData::from(Person::make([
            'gender' => 'beep boop im a computer',
        ]));
    })->throws(BadMethodCallException::class);

    it('filters ages of dependants', function () {
        expect(PersonData::from(Person::make([
            'age_of_dependants' => ',2,3',
        ])))->dependants->ageOfDependants->toBe([
            '2',
            '3',
        ]);
    });

    dataset('people', function () {
        yield 'empty person' => [
            fn () => new Person(),
        ];

        yield 'complete person' => [
            fn () => Person::factory()
                ->consumerIndividual()
                ->make(),
        ];

        yield 'Person With Incomes' => [
            fn () => Person::factory()
                ->consumerIndividual()
                ->withPaygIncome()
                ->withCentrelinkIncome()
                ->make(),
        ];

        yield 'Person With Missing Id Info' => [
            fn () => Person::factory()
                ->consumerIndividual()
                ->withoutMedicare()
                ->withoutPassport()
                ->make(),
        ];
    });
});
