<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Data\CreditPapers\AnnexuresData;
use App\Data\CreditPapers\BusinessAndFacilityData;
use App\Data\CreditPapers\BusinessData;
use App\Data\CreditPapers\CalculatorData;
use App\Data\CreditPapers\ConsolidatedGroupData;
use App\Data\CreditPapers\CreditPaperReportData;
use App\Data\CreditPapers\DocumentSetupData;
use App\Data\CreditPapers\PersonData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreditPaper::class, function () {
    it('has relationships', function () {
        $creditPaper = CreditPaper::factory()
            ->withReportData()
            ->create();

        expect($creditPaper)
            ->id->not->toBeNull()
            ->application->id->not->toBeNull()
            ->user->id->not->toBeNull();
    });

    it('checks if a report has been generated', function () {
        expect(CreditPaper::factory()->make())
            ->isPublished()->toBeFalse()
            ->isDraft()->toBeTrue();

        expect(CreditPaper::factory()->withReportData()->make())
            ->isPublished()->toBeFalse()
            ->isDraft()->toBeTrue();
    });

    it('saves and retrieves report data', function () {
        $saveReportData = new CreditPaperReportData(
            documentSetup: new DocumentSetupData(
                introduction: 'lorem ipsum 1',
                businessBackground: 'lorem ipsum 2',
                managementExperience: 'lorem ipsum 3',
            ),
            businessAndFacility: new BusinessAndFacilityData(
                hasBusinessStructureTree: true,
                consolidatedGroup: new ConsolidatedGroupData(
                    hasScorecard: true,
                    hasAnnualisedDataComments: true,
                    hasFinancialAnalysis: true,
                ),
                businesses: BusinessData::collection([
                    new BusinessData(
                        businessId: 'someBusiness',
                        hasDetails: true,
                        hasFinancialScorecard: true,
                        hasAnnualisedData: true,
                        hasFinancialAnalysis: true
                    ),
                ])
            ),
            annexures: new AnnexuresData(
                calculators: CalculatorData::collection([
                    new CalculatorData(
                        calculatorId: 'someCalculator'
                    ),
                ]),
                people: PersonData::collection([
                    new PersonData(
                        personId: 'somePerson',
                        hasPersonalDetails: true,
                        hasIdInformation: true,
                        hasCreditInformation: true,
                        hasAddressHistory: true
                    ),
                ])
            )
        );

        $creditPaper = CreditPaper::forceCreate([
            'application_id' => Application::factory()->create()->id,
            'user_id' => User::factory()->create()->id,
            'report_data' => $saveReportData,
        ]);

        expect($creditPaper->refresh()->report_data)
            ->documentSetup->introduction->toBe('lorem ipsum 1')
            ->documentSetup->businessBackground->toBe('lorem ipsum 2')
            ->documentSetup->managementExperience->toBe('lorem ipsum 3')
            ->businessAndFacility->hasBusinessStructureTree->toBeTrue()
            ->businessAndFacility->consolidatedGroup->hasScorecard->toBeTrue()
            ->businessAndFacility->consolidatedGroup->hasAnnualisedDataComments->toBeTrue()
            ->businessAndFacility->consolidatedGroup->hasFinancialAnalysis->toBeTrue()
            ->businessAndFacility->businesses->toHaveCount(1)
            ->businessAndFacility->businesses->first()->businessId->toBe('someBusiness')
            ->businessAndFacility->businesses->first()->hasDetails->toBeTrue()
            ->businessAndFacility->businesses->first()->hasFinancialScorecard->toBeTrue()
            ->businessAndFacility->businesses->first()->hasAnnualisedData->toBeTrue()
            ->businessAndFacility->businesses->first()->hasFinancialAnalysis->toBeTrue()
            ->annexures->calculators->toHaveCount(1)
            ->annexures->calculators->first()->calculatorId->toBe('someCalculator')
            ->annexures->people->toHaveCount(1)
            ->annexures->people->first()->personId->toBe('somePerson')
            ->annexures->people->first()->hasPersonalDetails->toBeTrue()
            ->annexures->people->first()->hasIdInformation->toBeTrue()
            ->annexures->people->first()->hasCreditInformation->toBeTrue()
            ->annexures->people->first()->hasAddressHistory->toBeTrue();
    });
});
