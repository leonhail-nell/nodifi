<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\TrustApplicantType;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Lenders\Integrations\Westpac\Enum\ApplicantType;
use App\Models\Application\Business;
use App\Nodifi\ModelStore;
use Database\Seeders\Scenarios\CompanyTrusteeApplicantWithAnIndustrialBendingMachine;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps trust applicant with company trustee', function () {
    $this->seedScenario(CompanyTrusteeApplicantWithAnIndustrialBendingMachine::class, LenderSlug::Capital);

    $dto = TrustApplicantType::fromBusiness($business = Business::first());

    expect($dto->UniqueID)->toBe(ModelStore::get($business));
    expect($dto->applicantRole)->toBe(ApplicantRole::Borrower);
    expect($dto->applicantType)->toBe(ApplicantType::Trust);

    expect($dto->trustName)->toBe('The Trustee for Tank Inspection and Maintenance Services Unit Trust');
    expect($dto->companyNumber->ABN)->toBe('53464863211');
    expect($dto->companyNumber->ACN)->toBeNull();
    expect($dto->companyName->companyFullName)->toBe('Tanklogix');

    expect($dto->contactDetails->email->emailAddress)->toBe('terrill.homenick@nodifi.test');
    expect($dto->contactDetails->workPhone->countryCode)->toBe('61');
    expect($dto->contactDetails->workPhone->areaCode)->toBe('07');
    expect($dto->contactDetails->workPhone->phoneNumber)->toBe('25730627');

    expect($dto->contactDetails->mobilePhone->countryCode)->toBe('61');
    expect($dto->contactDetails->mobilePhone->phoneNumber)->toBe('431336493');

    expect($dto->contactJobPosition)->toBe('Director');
    expect($dto->contactName)->toBe('Terrill Homenick');

    expect($dto->hasAssetsLiabilities)->toBe(YesNo::Yes);
    expect($dto->hasFinancialAnalysis)->toBe(YesNo::No);
    expect($dto->primaryApplicant)->toBe(YesNo::Yes);

    expect($dto->natureOfBusiness)->toBe('water tank manufacturing');
    expect($dto->ApraRegulated)->toBe(YesNo::No);
    expect($dto->trustees->trustee[0]->references->reference[0])->toBe(ModelStore::get(Business::firstWhere('acn_number', '627554947')));

    expect($dto->verification->businessCustomer)->toBe(YesNo::No);
});
