<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialEntityData;
use App\Models\Application\Business;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe('the commercial entity dto', function () {
    it('can be created from many types of businesses', function (callable $createBusiness) {
        expect(CommercialEntityData::from($createBusiness()))->toBeInstanceOf(CommercialEntityData::class);
    })->with([
        'complete primary company values' => fn () => Business::factory()
            ->primaryCompanyBusiness()
            ->create(),
        'the company business kind' => fn () => Business::factory()
            ->commercialCompany()
            ->create(),
        'the partnership business kind' => fn () => Business::factory()
            ->companyPartner()
            ->create(),
        'the trustee business kind' => fn () => Business::factory()
            ->companyTrustee()
            ->create(),
    ]);
});
