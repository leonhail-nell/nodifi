<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
    Passport::actingAs($this->actor);

    Date::setTestNow('2023-04-01');

    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();
    $this->application->owner()->associate($this->actor)->save();
    $this->application->group()->associate($this->actor->defaultGroup)->save();

    $this->paper = CreditPaper::first();
});

it('updates a full payload of data', function () {
    $tree = PartTree::make($this->application);

    $this->application->group->update([
        'abn' => '12345678901',
        'phone' => '0411111111',
        'email' => 'group@example.com',
        'address' => '123 Fake Street',
    ]);

    $this->actor->update([
        'phone' => '0400000000',
    ]);

    $this->resolveActor('admin')->update([
        'phone' => '0400000001',
    ]);

    patchJson(
        uri: route('api.v2.applications.forms.credit-papers.update', [
            'application' => $this->application->guid,
            'creditPaper' => $this->paper->id,
        ]),
        data: [
            'name' => 'Updated name',
            'reportData' => [
                'name' => 'Updated Name',
                'coverPage' => [
                    'enabled' => true,
                    'expanded' => true,
                    'documentColour' => '#123abc',
                    'title' => 'Foo bar',
                    'subtitle' => 'Lorem ipsum',
                ],
                'tableOfContents' => [
                    'enabled' => false,
                    'expanded' => true,
                    'pageBreak' => false,
                ],
                'brokerContactDetails' => [
                    'enabled' => true,
                    'expanded' => false,
                    'pageBreak' => true,
                    'group' => $this->application->group->id,
                    'people' => [
                        $this->actor->id,
                        $this->resolveActor('admin')->id,
                    ],
                ],
                'purpose' => [
                    'enabled' => false,
                    'expanded' => false,
                    'pageBreak' => false,
                    'content' => 'This is the purpose!',
                ],
                'clientOverview' => [
                    'enabled' => false,
                    'expanded' => true,
                    'pageBreak' => true,
                    'showBusinessBackground' => false,
                    'showManagementExperience' => true,
                    'showBusinessStrategy' => false,
                    'showPrimaryBorrowerDetails' => false,
                    'businessBackground' => 'This is the business background!',
                    'businessStrategy' => 'The business strategy.',
                    'managementExperience' => 'This is the management experence!',
                ],
                'consolidatedGroup' => [
                    'enabled' => true,
                    'expanded' => false,
                    'pageBreak' => false,
                    'financialScorecard' => false,
                    'profitability' => false,
                    'cashFlow' => false,
                    'fundingAndDebtServicing' => false,
                    'businessValue' => false,
                    'industryAnalysis' => false,
                    'observations' => false,
                ],
                'businessStructureTree' => [
                    'enabled' => true,
                    'expanded' => true,
                    'pageBreak' => true,
                    'structures' => [
                        [
                            'id' => $this->application->loan->primaryStructure()->id,
                            'enabled' => true,
                        ],
                        [
                            'id' => $this->application->loan->specialPurposeVehicles()->first()->id,
                            'enabled' => false,
                        ],
                    ],
                    'personStructures' => [],
                ],
                'proposedScenario' => [
                    'enabled' => false,
                    'expanded' => true,
                    'pageBreak' => false,
                    'debtServicingRatios' => true,
                    'commentary' => true,
                    'includeScenario' => true,
                    'entitySummary' => true,
                    'sourceAndFunds' => true,
                    'facilitiesDetailsBreakdown' => true,
                    'scenario' => $this->application->commercialScenarios->first()->id,
                ],
                'businessDetails' => [
                    'enabled' => true,
                    'expanded' => false,
                    'pageBreak' => true,
                    'businesses' => [
                        [
                            'id' => $this->application->businesses->first()->id,
                            'details' => true,
                            'financialScorecard' => true,
                            'financialAnalysis' => true,
                        ],
                        [
                            'id' => $this->application->businesses->get(1)->id,
                            'details' => false,
                            'financialScorecard' => false,
                            'financialAnalysis' => false,
                        ],
                        [
                            'id' => $this->application->businesses->get(2)->id,
                            'details' => true,
                            'financialScorecard' => true,
                            'financialAnalysis' => true,
                        ],
                        [
                            'id' => $this->application->businesses->get(3)->id,
                            'details' => false,
                            'financialScorecard' => false,
                            'financialAnalysis' => false,
                        ],
                    ],
                    'people' => [],
                ],
                'peopleDetails' => [
                    'enabled' => false,
                    'expanded' => true,
                    'pageBreak' => false,
                    'people' => [
                        [
                            'id' => $this->application->people->get(0)->id,
                            'personalDetails' => false,
                            'idInformation' => false,
                            'creditInformation' => false,
                            'addressHistory' => false,
                            'assetsAndLiabilities' => false,
                            'incomes' => false,
                            'generalExpenses' => false,
                        ],
                        [
                            'id' => $this->application->people->get(1)->id,
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'incomes' => true,
                            'generalExpenses' => true,
                        ],
                    ],
                ],
                'feasibility' => [
                    'enabled' => true,
                    'expanded' => false,
                    'pageBreak' => true,
                    'businesses' => [
                        [
                            'id' => $this->application->businesses->get(0)->id,
                            'tools' => [
                                [
                                    'id' => $this->application->calculators->get(0)->id,
                                    'enabled' => true,
                                ],
                                [
                                    'id' => $this->application->calculators->get(3)->id,
                                    'enabled' => false,
                                ],
                            ],
                            'pageBreak' => true,
                        ],
                        [
                            'id' => $this->application->businesses->get(1)->id,
                            'tools' => [
                                [
                                    'id' => $this->application->calculators->get(1)->id,
                                    'enabled' => true,
                                ],
                            ],
                            'pageBreak' => false,
                        ],
                    ],
                    'people' => [
                        [
                            'id' => $this->application->people->get(0)->id,
                            'tools' => [
                                [
                                    'id' => $this->application->calculators->get(2)->id,
                                    'enabled' => false,
                                ],
                            ],
                            'pageBreak' => true,
                        ],
                    ],
                ],
                'formulas' => [
                    'enabled' => true,
                    'expanded' => false,
                ],
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->id->toBe($this->paper->id)
                ->name->toBe('Updated name')
                ->shouldDisplayReportUri->toBeFalse()
                ->reportUri->toBe('')
                ->coverPage->toEqual([
                    'enabled' => true,
                    'expanded' => true,
                    'title' => 'Foo bar',
                    'subtitle' => 'Lorem ipsum',
                    'documentColour' => '#123abc',
                ])
                ->tableOfContents->toEqual([
                    'enabled' => false,
                    'pageBreak' => false,
                    'expanded' => true,
                ])
                ->brokerContactDetails->toEqual([
                    'enabled' => true,
                    'pageBreak' => true,
                    'expanded' => false,
                    'people' => [
                        [
                            'id' => $this->actor->id,
                            'name' => 'testing.user',
                            'phone' => '0400 000 000',
                            'email' => 'testing.user@nodifi.com.au',
                        ],
                        [
                            'id' => $this->resolveActor('admin')->id,
                            'name' => 'testing.admin',
                            'phone' => '0400 000 001',
                            'email' => 'testing.admin@nodifi.com.au',
                        ],
                    ],
                    'group' => [
                        'id' => $this->application->group->id,
                        'name' => 'Testing Group',
                        'phone' => '0411 111 111',
                        'email' => 'group@example.com',
                        'abn' => '12345678901',
                        'address' => '123 Fake Street',
                    ],
                ])
                ->purpose->toEqual([
                    'enabled' => false,
                    'pageBreak' => false,
                    'expanded' => false,
                    'content' => 'This is the purpose!',
                ])
                ->clientOverview->toEqual([
                    'enabled' => false,
                    'pageBreak' => true,
                    'expanded' => true,
                    'showPrimaryBorrowerDetails' => false,
                    'showBusinessBackground' => false,
                    'showManagementExperience' => true,
                    'showBusinessStrategy' => false,
                    'businessBackground' => 'This is the business background!',
                    'businessStrategy' => 'The business strategy.',
                    'managementExperience' => 'This is the management experence!',
                ])
                ->consolidatedGroup->toEqual([
                    'enabled' => true,
                    'pageBreak' => false,
                    'expanded' => false,
                    'financialScorecard' => false,
                    'profitability' => false,
                    'cashFlow' => false,
                    'fundingAndDebtServicing' => false,
                    'businessValue' => false,
                    'industryAnalysis' => false,
                    'observations' => false,
                ])
                ->businessStructureTree->toEqual([
                    'enabled' => true,
                    'pageBreak' => true,
                    'expanded' => true,
                    'structures' => [
                        [
                            'id' => $this->application->loan->primaryStructure()->id,
                            'name' => 'Smith Scaffolding',
                            'enabled' => true,
                        ],
                        [
                            'id' => $this->application->loan->specialPurposeVehicles()->first()->id,
                            'name' => 'Smith Scaffolding HR',
                            'enabled' => false,
                        ],
                        [
                            'id' => $this->application->loan->specialPurposeVehicles()->get(1)->id,
                            'name' => 'Smith Backup Scaffolding',
                            'enabled' => true,
                        ],
                        [
                            'id' => $this->application->loan->specialPurposeVehicles()->get(2)->id,
                            'name' => 'Smith & Smith Scaffolding',
                            'enabled' => true,
                        ],
                    ],
                    'personStructures' => [],
                ])
                ->proposedScenario->toEqual([
                    'enabled' => false,
                    'pageBreak' => false,
                    'expanded' => true,
                    'scenario' => $this->application->commercialScenarios->first()->id,
                    'entitySummary' => true,
                    'sourceAndFunds' => true,
                    'debtServicingRatios' => true,
                    'commentary' => true,
                    'facilitiesDetailsBreakdown' => true,
                ])
                ->businessDetails->enabled->toBeTrue()
                ->businessDetails->pageBreak->toBeTrue()
                ->businessDetails->expanded->toBeFalse()
                ->businessDetails->businesses->toEqual([
                    [
                        'id' => $this->application->businesses->get(0)->id,
                        'name' => 'Smith Scaffolding',
                        'details' => true,
                        'financialScorecard' => true,
                        'financialAnalysis' => true,
                    ],
                    [
                        'id' => $this->application->businesses->get(3)->id,
                        'name' => 'Smith & Smith Scaffolding',
                        'details' => false,
                        'financialScorecard' => false,
                        'financialAnalysis' => false,
                    ],
                    [
                        'id' => $this->application->businesses->get(2)->id,
                        'name' => 'Smith Backup Scaffolding',
                        'details' => true,
                        'financialScorecard' => true,
                        'financialAnalysis' => true,
                    ],
                    [
                        'id' => $this->application->businesses->get(1)->id,
                        'name' => 'Smith Scaffolding HR',
                        'details' => false,
                        'financialScorecard' => false,
                        'financialAnalysis' => false,
                    ],
                ])
                ->businessDetails->people->toBeArray()
                ->feasibility->toEqual([
                    'enabled' => true,
                    'pageBreak' => true,
                    'expanded' => false,
                    'businesses' => [
                        [
                            'id' => $this->application->businesses->get(0)->id,
                            'name' => 'Smith Scaffolding',
                            'tools' => [
                                [
                                    'id' => $this->application->calculators->get(3)->id,
                                    'name' => 'Business Activity Statement',
                                    'description' => 'Outlines the previous two fiscal quarters.',
                                    'createdAt' => '2023-04-01',
                                    'enabled' => false,
                                ],
                                [
                                    'id' => $this->application->calculators->get(4)->id,
                                    'name' => 'Property Development Funding Worksheet',
                                    'description' => 'A summary of Smith Scaffolding property investments.',
                                    'createdAt' => '2023-04-01',
                                    'enabled' => true,
                                ],
                            ],
                            'pageBreak' => true,
                        ],
                    ],
                    'people' => [
                        [
                            'id' => $this->application->people->get(0)->id,
                            'name' => 'Gary Smith',
                            'tools' => [
                                [
                                    'id' => $this->application->calculators->get(2)->id,
                                    'name' => 'Statement Of Position',
                                    'description' => "Gary Smith's assets and liabilities.",
                                    'createdAt' => '2023-04-01',
                                    'enabled' => false,
                                ],
                            ],
                            'pageBreak' => true,
                        ],
                    ],
                ])
                ->peopleDetails->toEqual([
                    'enabled' => false,
                    'pageBreak' => false,
                    'expanded' => true,
                    'people' => [
                        [
                            'id' => $this->application->people->get(2)->id,
                            'name' => 'Barry Smith',
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'incomes' => true,
                            'generalExpenses' => true,
                        ],
                        [
                            'id' => $this->application->people->get(0)->id,
                            'name' => 'Gary Smith',
                            'personalDetails' => false,
                            'idInformation' => false,
                            'creditInformation' => false,
                            'addressHistory' => false,
                            'assetsAndLiabilities' => false,
                            'incomes' => false,
                            'generalExpenses' => false,
                        ],
                        [
                            'id' => $this->application->people->get(3)->id,
                            'name' => 'George Smith',
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'incomes' => true,
                            'generalExpenses' => true,
                        ],
                        [
                            'id' => $this->application->people->get(1)->id,
                            'name' => 'Jenny Smith',
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'incomes' => true,
                            'generalExpenses' => true,
                        ],
                    ],
                ])
                ->formulas->toEqual([
                    'enabled' => true,
                    'expanded' => false,
                ]);
        });
});

it('validates the payload', function () {
    patchJson(
        uri: route('api.v2.applications.forms.credit-papers.update', [
            'application' => $this->application->guid,
            'creditPaper' => $this->paper->id,
        ]),
        data: [
            'name' => 'Foo',
            'reportData' => [],
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'reportData',
            'reportData.coverPage.enabled',
            'reportData.coverPage.expanded',
            'reportData.coverPage.documentColour',
            'reportData.coverPage.title',
            'reportData.coverPage.subtitle',
            'reportData.tableOfContents.enabled',
            'reportData.tableOfContents.expanded',
            'reportData.tableOfContents.pageBreak',
            'reportData.brokerContactDetails.enabled',
            'reportData.brokerContactDetails.expanded',
            'reportData.brokerContactDetails.pageBreak',
            'reportData.brokerContactDetails.group',
            'reportData.brokerContactDetails.people',
            'reportData.purpose.enabled',
            'reportData.purpose.expanded',
            'reportData.purpose.pageBreak',
            'reportData.purpose.content',
            'reportData.clientOverview.enabled',
            'reportData.clientOverview.expanded',
            'reportData.clientOverview.pageBreak',
            'reportData.clientOverview.showBusinessBackground',
            'reportData.clientOverview.showBusinessStrategy',
            'reportData.clientOverview.showManagementExperience',
            'reportData.clientOverview.showPrimaryBorrowerDetails',
            'reportData.clientOverview.businessBackground',
            'reportData.clientOverview.businessStrategy',
            'reportData.clientOverview.managementExperience',
            'reportData.consolidatedGroup.enabled',
            'reportData.consolidatedGroup.expanded',
            'reportData.consolidatedGroup.pageBreak',
            'reportData.consolidatedGroup.financialScorecard',
            'reportData.consolidatedGroup.profitability',
            'reportData.consolidatedGroup.cashFlow',
            'reportData.consolidatedGroup.fundingAndDebtServicing',
            'reportData.consolidatedGroup.businessValue',
            'reportData.consolidatedGroup.industryAnalysis',
            'reportData.consolidatedGroup.observations',
            'reportData.businessStructureTree.enabled',
            'reportData.businessStructureTree.expanded',
            'reportData.businessStructureTree.pageBreak',
            'reportData.businessStructureTree.structures',
            'reportData.businessStructureTree.personStructures',
            'reportData.proposedScenario.enabled',
            'reportData.proposedScenario.expanded',
            'reportData.proposedScenario.pageBreak',
            'reportData.proposedScenario.entitySummary',
            'reportData.proposedScenario.sourceAndFunds',
            'reportData.proposedScenario.debtServicingRatios',
            'reportData.proposedScenario.commentary',
            'reportData.proposedScenario.facilitiesDetailsBreakdown',
            'reportData.proposedScenario.scenario',
            'reportData.businessDetails.enabled',
            'reportData.businessDetails.expanded',
            'reportData.businessDetails.pageBreak',
            'reportData.businessDetails.businesses',
            'reportData.businessDetails.people',
            'reportData.feasibility.enabled',
            'reportData.feasibility.expanded',
            'reportData.feasibility.pageBreak',
            'reportData.feasibility.businesses',
            'reportData.feasibility.people',
            'reportData.peopleDetails.enabled',
            'reportData.peopleDetails.expanded',
            'reportData.peopleDetails.pageBreak',
            'reportData.peopleDetails.people',
            'reportData.formulas.enabled',
            'reportData.formulas.expanded',
        );
});
