<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe(BusinessData::class, function () {
    it('can be created from many types of businesses', function (callable $createBusiness) {
        expect(BusinessData::from($createBusiness()))->toBeInstanceOf(BusinessData::class);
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

    it('returns financial scorecard id if present', function () {
        $business = Business::factory()
            ->for($application = Application::factory()->create())
            ->create();

        // Attach another financial scorecard belonging to a different business on this application
        Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached(Business::factory()->for($application))
            ->create();

        $scorecard = Calculator::factory()
            ->financialScorecard()
            ->for($application)
            ->hasAttached($business)
            ->create();

        expect(BusinessData::from($business))->financialScorecardId->toBe($scorecard->id);
    });

    it('handles when financial scorecard id is not present', function () {
        $business = Business::factory()
            ->for(Application::factory())
            ->create();

        expect(BusinessData::from($business))->financialScorecardId->toBe('');
    });
});
