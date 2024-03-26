<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Data\CreditPapers\AnnexuresData;
use App\Data\CreditPapers\BusinessAndFacilityData;
use App\Data\CreditPapers\BusinessData;
use App\Data\CreditPapers\CalculatorData;
use App\Data\CreditPapers\ConsolidatedGroupData;
use App\Data\CreditPapers\CreditPaperReportData;
use App\Data\CreditPapers\DocumentSetupData;
use App\Data\CreditPapers\PersonData;
use App\Models\Application\Application;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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

    public function withReport()
    {
        return $this->state(fn () => [
            'generated_at' => $this->faker->dateTime(),
            'report_uri' => 'https://nodifi.cloud/link-to-download-report',
            'report_data' => new CreditPaperReportData(
                documentSetup: new DocumentSetupData(
                    introduction: 'My introduction.',
                    businessBackground: 'My business is very good.',
                    managementExperience: 'I have heaps of management experience.',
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
                            businessId: 'business id',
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
                            calculatorId: 'calculator id'
                        ),
                    ]),
                    people: PersonData::collection([
                        new PersonData(
                            personId: 'person id',
                            hasPersonalDetails: true,
                            hasIdInformation: true,
                            hasCreditInformation: true,
                            hasAddressHistory: true
                        ),
                    ])
                )
            ),
        ]);
    }
}
