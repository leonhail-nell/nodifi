<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\TotalIncomesData;
use App\Data\MoneyData;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\IncomeSituation;
use Tests\TenantedTestCase;

class TotalIncomesDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_total_income_data()
    {
        $application = Application::factory()->consumerJoint()->create();
        $primaryApplicant = $application->people->filter(fn ($person) => $person->isPrimaryApplicant())->first();
        $secondaryApplicant = $application->people->filter(fn ($person) => $person->isSecondaryApplicant())->first();

        $primaryApplicantTest = TotalIncomesData::fromPerson($primaryApplicant);
        $secondaryApplicantTest = TotalIncomesData::fromPerson($secondaryApplicant);

        $this->assertInstanceOf(TotalIncomesData::class, $primaryApplicantTest);
        $this->assertInstanceOf(MoneyData::class, $primaryApplicantTest->totalPrimaryIncome);
        $this->assertInstanceOf(MoneyData::class, $primaryApplicantTest->totalSecondaryIncome);
        $this->assertInstanceOf(MoneyData::class, $primaryApplicantTest->totalIncome);

        $this->assertEquals($primaryApplicantTest->totalPrimaryIncome->value, '119442.00');
        $this->assertEquals($secondaryApplicantTest->totalPrimaryIncome->value, '12345.00');

        $this->assertEquals($primaryApplicantTest->totalSecondaryIncome->value, '266.50');
        $this->assertEquals($secondaryApplicantTest->totalSecondaryIncome->value, '54587.50');

        $this->assertEquals($primaryApplicantTest->totalIncome->value, '119708.50');
        $this->assertEquals($secondaryApplicantTest->totalIncome->value, '66932.50');

        $this->assertEquals($primaryApplicantTest->totalPrimaryIncome->currency, '$119,442.00');
        $this->assertEquals($primaryApplicantTest->totalSecondaryIncome->currency, '$266.50');
        $this->assertEquals($primaryApplicantTest->totalIncome->currency, '$119,708.50');

    }

    /** @test */
    public function it_creates_and_returns_the_correct_total_income_data_with_split_income()
    {
        $application = Application::factory()->consumerJoint()->create();
        $primaryApplicant = $application->people->filter(fn ($person) => $person->isPrimaryApplicant())->first();
        $secondaryApplicant = $application->people->filter(fn ($person) => $person->isSecondaryApplicant())->first();

        $rentalIncome = $application->incomes()->save(
            Income::factory()->consumerIndividual()->make(
                [
                    'income_situation' => IncomeSituation::secondary()->value,
                    'employment_on_probation' => null,
                    'estimated_term_in_months' => null,
                    'self_employed_date_registered_gst' => null,
                    'net_monthly_amount' => 3000,
                    'primary_income_split' => 60,
                    'kind_id' => (string) IncomeKind::rentalIncome(),
                ])
        );

        $rentalIncome->people()->attach([$primaryApplicant->id, $secondaryApplicant->id]);
        $rentalIncome->save();

        $primaryApplicantTest = TotalIncomesData::fromPerson($primaryApplicant);
        $secondaryApplicantTest = TotalIncomesData::fromPerson($secondaryApplicant);

        $this->assertInstanceOf(TotalIncomesData::class, $primaryApplicantTest);
        $this->assertInstanceOf(MoneyData::class, $primaryApplicantTest->totalPrimaryIncome);
        $this->assertInstanceOf(MoneyData::class, $primaryApplicantTest->totalSecondaryIncome);
        $this->assertInstanceOf(MoneyData::class, $primaryApplicantTest->totalIncome);

        $this->assertEquals($primaryApplicantTest->totalPrimaryIncome->value, '119442.00');
        $this->assertEquals($secondaryApplicantTest->totalPrimaryIncome->value, '12345.00');

        $this->assertEquals($primaryApplicantTest->totalSecondaryIncome->value, '2066.50');
        $this->assertEquals($secondaryApplicantTest->totalSecondaryIncome->value, '55787.50');

        $this->assertEquals($primaryApplicantTest->totalIncome->value, '121508.50');
        $this->assertEquals($secondaryApplicantTest->totalIncome->value, '68132.50');
    }
}
