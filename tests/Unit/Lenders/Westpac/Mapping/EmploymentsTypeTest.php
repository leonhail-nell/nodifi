<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\EmploymentsType;
use App\Lenders\Integrations\Westpac\DataTransferObjects\EmploymentType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

beforeEach(function () {
    $this->seedScenario(IndividualPartnershipWithPrivateToolsOfTradeSale::class, LenderSlug::Westpac);
});

it('correctly maps employments', function () {
    $dto = EmploymentsType::fromPerson(
        $person = Person::first()
    );

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->employment)->toHaveCount(1);

    tap($dto->employment[0], function (EmploymentType $employment) use ($person) {
        expect($employment->UniqueID)->toBe(ModelStore::get($person->incomes->first()));
        expect($employment->employmentType)->toBe(Enum\EmploymentType::SelfEmployed);
        expect($employment->employerName)->toBe('Jane Doe and John Doe');
        expect($employment->employerABN)->toBeNull();
        $this->assertValidUlid($employment->employerAddress->UniqueID);
        expect($employment->employerAddress->addressPurposeType)->toBeNull();
        $this->assertValidUlid($employment->employerAddress->nonStdAddress->UniqueID);
        expect($employment->employerAddress->nonStdAddress->nonStdAddressDetail)->toBe('1/2A Marion Road');
        expect($employment->employerAddress->townCity)->toBe('Netley');
        expect($employment->employerAddress->state)->toBe(Enum\State::SA);
        expect($employment->employerAddress->postcode)->toBe('5037');
        expect($employment->employerAddress->country)->toBe(Enum\Country::AU);
        expect($employment->employerAddress->startAndEndDates)->toBeNull();
        expect(Date::parse('2020-01-01')->equalTo($employment->startAndEndDates->startDate))->toBeTrue();
        expect($employment->startAndEndDates->endDate)->toBeNull();
    });

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises employments', function () {
    $person = Person::first();

    tap(EmploymentsType::fromPerson($person)->toArray(), function (array $dto) use ($person) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['Employment'])->toHaveCount(1);
        expect($dto['Employment'][0]['_attributes']['UniqueID'])->toBe(ModelStore::get($person->incomes->first()));
        expect($dto['Employment'][0]['EmploymentType'])->toBe('SelfEmployed');
        expect($dto['Employment'][0]['EmployerName'])->toBe('Jane Doe and John Doe');
        $this->assertArrayNotHasKey('EmployerABN', $dto['Employment'][0]);
        $this->assertValidUlid($dto['Employment'][0]['EmployerAddress']['_attributes']['UniqueID']);
        $this->assertValidUlid($dto['Employment'][0]['EmployerAddress']['NonStdAddress']['_attributes']['UniqueID']);
        $this->assertValidUlid($dto['Employment'][0]['EmployerAddress']['NonStdAddress']['_attributes']['UniqueID']);
        expect($dto['Employment'][0]['EmployerAddress']['NonStdAddress']['NonStdAddressDetail'])->toBe('1/2A Marion Road');
        expect($dto['Employment'][0]['EmployerAddress']['TownCity'])->toBe('Netley');
        expect($dto['Employment'][0]['EmployerAddress']['State'])->toBe('SA');
        expect($dto['Employment'][0]['EmployerAddress']['Postcode'])->toBe('5037');
        expect($dto['Employment'][0]['EmployerAddress']['Country'])->toBe('AU');
        expect($dto['Employment'][0]['StartAndEndDates']['StartDate'])->toBe('1/1/2020');
        $this->assertArrayNotHasKey('EndDate', $dto['Employment'][0]['StartAndEndDates']);
    });
});
