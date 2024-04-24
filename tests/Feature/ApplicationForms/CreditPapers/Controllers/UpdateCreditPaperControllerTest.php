<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Controllers\UpdateCreditPaperController;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CreditPaper;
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

    $this->paper = CreditPaper::first();
});

describe(UpdateCreditPaperController::class, function () {
    it('authorises the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        patchJson(
            uri: route('api.v2.applications.forms.credit-papers.update', [
                'application' => $this->application->guid,
                'creditPaper' => $this->paper->id,
            ]),
        )->assertForbidden();
    });

    it('updates a full payload of data', function () {
        patchJson(
            uri: route('api.v2.applications.forms.credit-papers.update', [
                'application' => $this->application->guid,
                'creditPaper' => $this->paper->id,
            ]),
            data: [
                'name' => 'Updated name',
                'reportData' => [
                    'introduction' => [
                        'text' => 'Updated introduction',
                        'enabled' => true,
                    ],
                    'businessBackground' => [
                        'text' => 'Updated business background',
                        'enabled' => true,
                    ],
                    'managementExperience' => [
                        'text' => 'Updated management experience',
                        'enabled' => true,
                    ],
                    'structure' => [
                        'scorecard' => true,
                        'annualisedDataComments' => true,
                        'financialAnalysis' => true,
                        'treeStructure' => true,
                    ],
                    'proposedScenario' => [
                        'includeScenario' => true,
                        'id' => CommercialScenario::first()->id,
                        'servicing' => true,
                        'commentary' => true,
                    ],
                    'businessDetails' => [
                        [
                            'id' => $this->application->businesses->first()->id,
                            'details' => true,
                            'financialScorecard' => true,
                            'financialAnalysis' => true,
                        ],
                        [
                            'id' => $this->application->businesses->get(1)->id,
                            'details' => true,
                            'financialScorecard' => true,
                            'financialAnalysis' => true,
                        ],
                        [
                            'id' => $this->application->businesses->get(2)->id,
                            'details' => true,
                            'financialScorecard' => true,
                            'financialAnalysis' => true,
                        ],
                        [
                            'id' => $this->application->businesses->get(3)->id,
                            'details' => true,
                            'financialScorecard' => true,
                            'financialAnalysis' => true,
                        ],
                    ],
                    'personDetails' => [
                        [
                            'id' => $this->application->people->get(0)->id,
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'generalExpenses' => true,
                        ],
                        [
                            'id' => $this->application->people->get(1)->id,
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'generalExpenses' => true,
                        ],
                        [
                            'id' => $this->application->people->get(2)->id,
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'generalExpenses' => true,
                        ],
                        [
                            'id' => $this->application->people->get(3)->id,
                            'personalDetails' => true,
                            'idInformation' => true,
                            'creditInformation' => true,
                            'addressHistory' => true,
                            'assetsAndLiabilities' => true,
                            'generalExpenses' => true,
                        ],
                    ],
                    'businessFeasibilities' => [
                        [
                            'id' => $this->application->businesses->get(0)->id,
                            'calculators' => [
                                [
                                    'id' => $this->application->calculators->get(0)->id,
                                    'enabled' => true,
                                ],
                            ],
                        ],
                        [
                            'id' => $this->application->businesses->get(1)->id,
                            'calculators' => [
                                [
                                    'id' => $this->application->calculators->get(1)->id,
                                    'enabled' => true,
                                ],
                            ],
                        ],
                    ],
                    'personFeasibilities' => [
                        [
                            'id' => $this->application->people->get(0)->id,
                            'calculators' => [
                                [
                                    'id' => $this->application->calculators->get(2)->id,
                                    'enabled' => true,
                                ],
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->name->toBe('Updated name')
                    ->reportData->toBe([
                        'introduction' => [
                            'text' => 'Updated introduction',
                            'enabled' => true,
                        ],
                        'businessBackground' => [
                            'text' => 'Updated business background',
                            'enabled' => true,
                        ],
                        'managementExperience' => [
                            'text' => 'Updated management experience',
                            'enabled' => true,
                        ],
                        'structure' => [
                            'hasConsolidatedGroup' => true,
                            'scorecard' => true,
                            'annualisedDataComments' => true,
                            'financialAnalysis' => true,
                            'treeStructure' => true,
                        ],
                        'proposedScenario' => [
                            'includeScenario' => true,
                            'id' => CommercialScenario::first()->id,
                            'servicing' => true,
                            'commentary' => true,
                        ],
                        'businessDetails' => [
                            [
                                'id' => $this->application->businesses->first()->id,
                                'name' => 'Smith Scaffolding',
                                'details' => true,
                                'financialScorecard' => true,
                                'financialAnalysis' => true,
                            ],
                            [
                                'id' => $this->application->businesses->get(1)->id,
                                'name' => 'Smith Scaffolding HR',
                                'details' => true,
                                'financialScorecard' => true,
                                'financialAnalysis' => true,
                            ],
                            [
                                'id' => $this->application->businesses->get(2)->id,
                                'name' => 'Smith Backup Scaffolding',
                                'details' => true,
                                'financialScorecard' => true,
                                'financialAnalysis' => true,
                            ],
                            [
                                'id' => $this->application->businesses->get(3)->id,
                                'name' => 'Smith & Smith Scaffolding',
                                'details' => true,
                                'financialScorecard' => true,
                                'financialAnalysis' => true,
                            ],
                        ],
                        'personDetails' => [
                            [
                                'id' => $this->application->people->get(0)->id,
                                'name' => 'Gary Smith',
                                'personalDetails' => true,
                                'idInformation' => true,
                                'creditInformation' => true,
                                'addressHistory' => true,
                                'assetsAndLiabilities' => true,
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
                                'generalExpenses' => true,
                            ],
                            [
                                'id' => $this->application->people->get(2)->id,
                                'name' => 'Barry Smith',
                                'personalDetails' => true,
                                'idInformation' => true,
                                'creditInformation' => true,
                                'addressHistory' => true,
                                'assetsAndLiabilities' => true,
                                'generalExpenses' => true,
                            ],
                            [
                                'id' => $this->application->people->get(3)->id,
                                'name' => 'George Smith',
                                'personalDetails' => true,
                                'idInformation' => true,
                                'creditInformation' => true,
                                'addressHistory' => true,
                                'assetsAndLiabilities' => true,
                                'generalExpenses' => true,
                            ],
                        ],
                        'businessFeasibilities' => [
                            [
                                'id' => $this->application->businesses->get(0)->id,
                                'name' => 'Smith Scaffolding',
                                'calculators' => [
                                    [
                                        'id' => $this->application->calculators->get(0)->id,
                                        'name' => 'Financial Scorecard',
                                        'description' => 'description',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                    [
                                        'id' => $this->application->calculators->get(3)->id,
                                        'name' => 'Business Activity Statement',
                                        'description' => 'Outlines the previous two fiscal quarters.',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                    [
                                        'id' => $this->application->calculators->get(4)->id,
                                        'name' => 'Property Development Funding Worksheet',
                                        'description' => 'A summary of Smith Scaffolding property investments.',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                ],
                            ],
                            [
                                'id' => $this->application->businesses->get(1)->id,
                                'name' => 'Smith Scaffolding HR',
                                'calculators' => [
                                    [
                                        'id' => $this->application->calculators->get(1)->id,
                                        'name' => 'Financial Scorecard',
                                        'description' => 'description',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                ],
                            ],
                            [
                                'id' => $this->application->businesses->get(2)->id,
                                'name' => 'Smith Backup Scaffolding',
                                'calculators' => [
                                    [
                                        'id' => $this->application->calculators->get(0)->id,
                                        'name' => 'Financial Scorecard',
                                        'description' => 'description',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                ],
                            ],
                            [
                                'id' => $this->application->businesses->get(3)->id,
                                'name' => 'Smith & Smith Scaffolding',
                                'calculators' => [
                                    [
                                        'id' => $this->application->calculators->get(0)->id,
                                        'name' => 'Financial Scorecard',
                                        'description' => 'description',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                ],
                            ],
                        ],
                        'personFeasibilities' => [
                            [
                                'id' => $this->application->people->get(0)->id,
                                'name' => 'Gary Smith',
                                'calculators' => [
                                    [
                                        'id' => $this->application->calculators->get(2)->id,
                                        'name' => 'Statement Of Position',
                                        'description' => 'Gary Smith\'s assets and liabilities.',
                                        'createdAt' => '2023-04-01T00:00:00+00:00',
                                        'enabled' => true,
                                    ],
                                ],
                            ],
                        ],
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
                'reportData' => [
                    'introduction' => [
                        'enabled' => true,
                    ],
                ],
            ]
        )
            ->assertBadRequest()
            ->assertValidationFields(
                'businessBackground',
                'businessDetails',
                'businessFeasibilities',
                'managementExperience',
                'personDetails',
                'personFeasibilities',
                'proposedScenario',
                'structure'
            );
    });

    it('updates a blank text field', function () {
        patchJson(
            uri: route('api.v2.applications.forms.credit-papers.update', [
                'application' => $this->application->guid,
                'creditPaper' => $this->paper->id,
            ]),
            data: [
                'name' => '',
                'reportData' => [
                    'introduction' => [
                        'text' => '',
                        'enabled' => true,
                    ],
                    'businessBackground' => [
                        'text' => '',
                        'enabled' => true,
                    ],
                    'managementExperience' => [
                        'text' => '',
                        'enabled' => true,
                    ],
                    'structure' => [
                        'hasConsolidatedGroup' => true,
                        'scorecard' => true,
                        'annualisedDataComments' => true,
                        'financialAnalysis' => true,
                        'treeStructure' => true,
                    ],
                    'proposedScenario' => [
                        'includeScenario' => true,
                        'id' => CommercialScenario::first()->id,
                        'servicing' => true,
                        'commentary' => true,
                    ],
                    'businessDetails' => [],
                    'personDetails' => [],
                    'businessFeasibilities' => [],
                    'personFeasibilities' => [],
                ],
            ]
        )
            ->assertOk();

        expect($this->paper->refresh())
            ->name->toBe('')
            ->report_data->introduction->text->toBe('')
            ->report_data->businessBackground->text->toBe('')
            ->report_data->managementExperience->text->toBe('');
    });
});
