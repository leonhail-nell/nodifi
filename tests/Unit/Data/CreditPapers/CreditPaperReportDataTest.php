<?php

declare(strict_types=1);

use App\Models\Application\CreditPaper;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can deserialise the v1 report data.', function () {
    $creditPaper = CreditPaper::factory()->create();

    $creditPaper->setRawAttributes([
        'report_data' => test()->fixture('serialised-credit-paper-data/version-one-report-data', false),
    ])->save();

    expect($creditPaper->report_data->toArray())->toEqual([
        'sections' => [
            'coverPage' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'tableOfContents' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'brokerContactDetails' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'purpose' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'clientOverview' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'consolidatedGroup' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'businessStructureTree' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'proposedScenario' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'businessDetails' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'peopleDetails' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'feasibility' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'formulas' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
        ],
        'coverPage' => [
            'colour' => '',
            'title' => '',
            'subtitle' => '',
        ],
        'clientOverview' => [
            'showPrimaryBorrowerDetails' => true,
        ],
        'brokerContactDetails' => [
            'group' => null,
            'users' => [],
        ],
        'consolidatedGroup' => [
            'financialScorecard' => true,
            'profitability' => true,
            'cashFlow' => true,
            'fundingAndDebtServicing' => true,
            'businessValue' => true,
            'industryAnalysis' => true,
            'observations' => true,
        ],
        'businessStructureTree' => [
            'structures' => [],
        ],
        'peopleStructureTree' => [
            'structures' => [],
        ],
        'structure' => [
            'scorecard' => false,
            'treeStructure' => true,
            'financialAnalysis' => false,
            'annualisedDataComments' => false,
            'includeFormulas' => true,
        ],
        'introduction' => [
            'text' => '<p style="margin: 14px 0;">Release of $2 million of equity from the business to invest in personal assets. The equity release is to be split equally across both Directors, being John Smith and Jane Smith.</p>',
            'enabled' => true,
        ],
        'personDetails' => [
            [
                'id' => '909970453740281856',
                'idInformation' => false,
                'addressHistory' => true,
                'generalExpenses' => false,
                'personalDetails' => true,
                'creditInformation' => false,
                'assetsAndLiabilities' => false,
                'incomes' => true,
            ],
            [
                'id' => '909972043281620992',
                'idInformation' => false,
                'addressHistory' => true,
                'generalExpenses' => false,
                'personalDetails' => true,
                'creditInformation' => false,
                'assetsAndLiabilities' => false,
                'incomes' => true,
            ],
        ],
        'businessDetails' => [
            [
                'id' => '909971129404841984',
                'details' => true,
                'financialAnalysis' => true,
                'financialScorecard' => true,
            ],
            [
                'id' => '909972353265778688',
                'details' => true,
                'financialAnalysis' => false,
                'financialScorecard' => false,
            ],
            [
                'id' => '909974559132221440',
                'details' => true,
                'financialAnalysis' => false,
                'financialScorecard' => false,
            ],
            [
                'id' => '909972504398110720',
                'details' => true,
                'financialAnalysis' => false,
                'financialScorecard' => false,
            ],
            [
                'id' => '909972711543128064',
                'details' => true,
                'financialAnalysis' => false,
                'financialScorecard' => false,
            ],
        ],
        'spvDetails' => [],
        'proposedScenario' => [
            'id' => '909988947652943872',
            'servicing' => true,
            'commentary' => true,
            'includeScenario' => true,
            'entitySummary' => true,
            'sourceAndFunds' => true,
            'facilitiesDetailsBreakdown' => true,
        ],
        'businessBackground' => [
            'text' => '<p style="margin: 14px 0;">Founded in 2018, by John and Jane who identified a gap in the property rental market and believed that property management should be done differently. Their idea was to set up a services offering where the property managers have skin in the game in providing their clients with highest levels of service rather than simply acting on an agency basis.&nbsp;</p><p style="margin: 14px 0;">The key differentiator for the business is the provision of their comprehensive rent guarantee. Property Rentals Pty Ltd offer Australia’s most comprehensive rent guarantee, known as Rent Certainty. Their commitment is to pay the rent when a property is vacant, when a tenant falls into arrears and rental top up when they fall and pass-through rent increases.&nbsp;</p><p style="margin: 14px 0;">They have also been first movers in the co-living space. Given that this is a growing industry in Australia due to the severe shortage of rental properties, the business is well positioned to capture a large share given the rental guarantee offer. They have a specific offering for rooming houses for investors (also known as Class 1B accommodation) and assist from site acquisition through to the final build and ongoing management.&nbsp;</p><p style="margin: 14px 0;">Underpinning all of the above offerings, the business has invested heavily in the digitization of all internal and customer-facing processes allowing all key interactions to be digital. Finally, they have invested heavily in the people in their business. The team has been able to attract and retain people in all regions to manage the local area as a quasi business owner. They have a total of 32 FTE and an additional 10 casuals to manage surge demand. 75% of the employees are full time and have been with the business since the beginning and during COVID.</p>',
            'enabled' => true,
        ],
        'businessStrategy' => [
            'text' => '<p style="margin: 14px 0;">The best strat.</p>',
            'enabled' => true,
        ],
        'personFeasibilities' => [
            [
                'id' => '909971129404841984',
                'calculators' => [['id' => '909971129857826816', 'enabled' => true]],
                'pageBreak' => false,
            ],
        ],
        'managementExperience' => [
            'text' => "<p style=\"margin: 14px 0;\">John Smith - was in sales and worked for ABC Corp, Care Dealer group and then moved to PC Ltd. John's role at PC was to start sales teams from scratch for any companies that had been acquired. In terms of Property Rentals PL, he has been instrumental in securing all the partnerships with distribution partners and nurturing those from initial meeting to securing agreements to offer the rental guarantee and manage the properties sold by these companies.</p><p style=\"margin: 14px 0;\">Jane Smith - also founded the business in 2018 after finishing work with a corporate. Jane's talents are in analytics and structuring of overall risk profiles. She created the Rent Guarantee product and associated risk exposure management and has also driven the process design within the business and all technical elements that have enabled the business to operate efficiently.</p><p style=\"margin: 14px 0;\">Their combined and complimentary skillsets have allowed them to grow the business rapidly over the past 5 years.</p>",
            'enabled' => true,
        ],
        'businessFeasibilities' => [
            [
                'id' => '909971129404841984',
                'calculators' => [['id' => '909971129857826816', 'enabled' => true]],
                'pageBreak' => false,
            ],
            [
                'id' => '909972353265778688',
                'calculators' => [['id' => '909972353693597696', 'enabled' => false]],
                'pageBreak' => false,
            ],
            [
                'id' => '909974559132221440',
                'calculators' => [['id' => '909974559560040448', 'enabled' => false]],
                'pageBreak' => false,
            ],
            [
                'id' => '909972504398110720',
                'calculators' => [['id' => '909972504771403776', 'enabled' => false]],
                'pageBreak' => false,
            ],
            [
                'id' => '909972711543128064',
                'calculators' => [['id' => '909972712054833152', 'enabled' => false]],
                'pageBreak' => false,
            ],
        ],
    ]);
});

it('can deserialise the v2 report data prior to sole trader updates.', function () {
    $creditPaper = CreditPaper::factory()->create();

    $creditPaper->setRawAttributes([
        'report_data' => test()->fixture('serialised-credit-paper-data/version-two-report-data', false),
    ])->save();

    expect($creditPaper->report_data->toArray())->toEqual([
        'introduction' => [
            'text' => '<p>The purpose of rice</p>',
            'enabled' => true,
        ],
        'businessBackground' => [
            'text' => '<p>The background of the customer</p>',
            'enabled' => true,
        ],
        'managementExperience' => [
            'text' => '',
            'enabled' => true,
        ],
        'structure' => [
            'scorecard' => true,
            'annualisedDataComments' => true,
            'financialAnalysis' => true,
            'treeStructure' => true,
            'includeFormulas' => true,
        ],
        'proposedScenario' => [
            'includeScenario' => true,
            'id' => null,
            'servicing' => true,
            'commentary' => true,
            'entitySummary' => true,
            'sourceAndFunds' => true,
            'facilitiesDetailsBreakdown' => true,
        ],
        'businessDetails' => [
            [
                'id' => '391292629033078784',
                'details' => true,
                'financialScorecard' => true,
                'financialAnalysis' => true,
            ],
            [
                'id' => '391292835140345856',
                'details' => true,
                'financialScorecard' => true,
                'financialAnalysis' => true,
            ],
        ],
        'personDetails' => [
            [
                'id' => '391292735771832320',
                'personalDetails' => true,
                'idInformation' => true,
                'creditInformation' => true,
                'addressHistory' => true,
                'assetsAndLiabilities' => true,
                'incomes' => true,
                'generalExpenses' => true,
            ],
            [
                'id' => '391292894794518528',
                'personalDetails' => true,
                'idInformation' => true,
                'creditInformation' => true,
                'addressHistory' => true,
                'assetsAndLiabilities' => true,
                'incomes' => true,
                'generalExpenses' => true,
            ],
        ],
        'businessFeasibilities' => [],
        'personFeasibilities' => [],
        'businessStrategy' => [
            'text' => '<p>Whats your rice strategy?</p>',
            'enabled' => true,
        ],
        'sections' => [
            'coverPage' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'tableOfContents' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'brokerContactDetails' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'purpose' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'clientOverview' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'consolidatedGroup' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'businessStructureTree' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'proposedScenario' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'businessDetails' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'peopleDetails' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'feasibility' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
            'formulas' => [
                'enabled' => true,
                'expanded' => true,
                'pageBreak' => true,
            ],
        ],
        'coverPage' => [
            'colour' => '',
            'title' => '',
            'subtitle' => '',
        ],
        'clientOverview' => [
            'showPrimaryBorrowerDetails' => true,
        ],
        'brokerContactDetails' => [
            'group' => '2',
            'users' => [],
        ],
        'consolidatedGroup' => [
            'financialScorecard' => true,
            'profitability' => true,
            'cashFlow' => true,
            'fundingAndDebtServicing' => true,
            'businessValue' => true,
            'industryAnalysis' => true,
            'observations' => true,
        ],
        'businessStructureTree' => [
            'structures' => [
                [
                    'id' => '391292629288931328',
                    'enabled' => true,
                ],
            ],
        ],
        'peopleStructureTree' => [
            'structures' => [],
        ],
        'spvDetails' => [],
    ]);
});
