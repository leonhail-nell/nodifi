<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Data\CreditPapers;
use App\Models\Application\Application;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Spatie\LaravelData\DataCollection;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CreditPaper>
 */
class CreditPaperFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'application_id' => Application::factory(),
            'user_id' => User::factory(),
        ];
    }

    public function withReportData()
    {
        return $this->state(fn () => [
            'report_data' => new CreditPapers\CreditPaperReportData(
                introduction: new CreditPapers\TextData(
                    text: 'The introduction.',
                    enabled: true,
                ),
                businessBackground: new CreditPapers\TextData(
                    text: 'The business background.',
                    enabled: true,
                ),
                businessStrategy: new CreditPapers\TextData(
                    text: 'The business strategy.',
                    enabled: true,
                ),
                managementExperience: new CreditPapers\TextData(
                    text: 'The management experience.',
                    enabled: true,
                ),
                structure: new CreditPapers\StructureData(
                    scorecard: false,
                    annualisedDataComments: true,
                    financialAnalysis: false,
                    treeStructure: true,
                ),
                proposedScenario: new CreditPapers\ProposedScenarioData(
                    includeScenario: false,
                    id: null,
                    servicing: true,
                    commentary: false,
                ),
                businessDetails: CreditPapers\BusinessData::collect([
                    new CreditPapers\BusinessData(
                        id: '1',
                        details: true,
                        financialScorecard: false,
                        financialAnalysis: false,
                    ),
                ], DataCollection::class),
                personDetails: CreditPapers\PersonData::collect([
                    new CreditPapers\PersonData(
                        id: '2',
                        personalDetails: false,
                        idInformation: false,
                        creditInformation: false,
                        addressHistory: false,
                        assetsAndLiabilities: false,
                        generalExpenses: false,
                    ),
                ], DataCollection::class),
                businessFeasibilities: CreditPapers\FeasibilityData::collect([
                    new CreditPapers\FeasibilityData(
                        id: '3',
                        calculators: CreditPapers\CalculatorData::collect([
                            new CreditPapers\CalculatorData(
                                id: '4',
                                enabled: true
                            ),
                        ], DataCollection::class),
                        pageBreak: false,
                    ),
                ], DataCollection::class),
                personFeasibilities: CreditPapers\FeasibilityData::collect([
                    new CreditPapers\FeasibilityData(
                        id: '5',
                        calculators: CreditPapers\CalculatorData::collect([
                            new CreditPapers\CalculatorData(
                                id: '6',
                                enabled: false
                            ),
                        ], DataCollection::class),
                        pageBreak: false,
                    ),
                ], DataCollection::class)
            ),
        ]);
    }
}
