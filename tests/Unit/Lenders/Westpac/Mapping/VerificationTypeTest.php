<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\VerificationType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps verification', function () {
    $dto = VerificationType::fromPerson(Person::factory()->create());

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->businessCustomer)->toBe(YesNo::No);

    $this->assertValidUlid($dto->privacyConsent->UniqueID);
    expect($dto->privacyConsent->privacyConsentType)->toEqual(Enum\PrivacyConsentType::Electronic);

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->toArray())
    )->toMatchSnapshot();
});

it('correctly serialises verification', function () {
    $dto = VerificationType::fromPerson(Person::factory()->create());

    tap($dto->toArray(), function (array $dto) {
        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['BusinessCustomer'])->toBe('No');
        $this->assertValidUlid($dto['PrivacyConsent']['_attributes']['UniqueID']);
        expect($dto['PrivacyConsent']['PrivacyConsentType'])->toBe('Electronic');
    });
});
