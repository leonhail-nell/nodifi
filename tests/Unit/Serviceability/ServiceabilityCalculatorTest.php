<?php

namespace Tests\Unit\Serviceability;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Acl;
use App\Nodifi\Serviceability\Calculator\Afs;
use App\Nodifi\Serviceability\Calculator\Ammf;
use App\Nodifi\Serviceability\Calculator\Calculator as BaseCalculator;
use App\Nodifi\Serviceability\Calculator\Finance1;
use App\Nodifi\Serviceability\Calculator\FirstMac;
use App\Nodifi\Serviceability\Calculator\Gedda;
use App\Nodifi\Serviceability\Calculator\Gla;
use App\Nodifi\Serviceability\Calculator\Latitude;
use App\Nodifi\Serviceability\Calculator\Liberty;
use App\Nodifi\Serviceability\Calculator\Macquarie;
use App\Nodifi\Serviceability\Calculator\Money3;
use App\Nodifi\Serviceability\Calculator\MoneyPlace;
use App\Nodifi\Serviceability\Calculator\NowFinance;
use App\Nodifi\Serviceability\Calculator\Pepper;
use App\Nodifi\Serviceability\Calculator\Plenti;
use App\Nodifi\Serviceability\Calculator\SocietyOne;
use App\Nodifi\Serviceability\Calculator\Wisr;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Illuminate\Support\Facades\App;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\AssertsMoney;
use Tests\Feature\Services\ServiceabilityCalculator\Concerns\HasServiceabilityInput;
use Tests\TestCase;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 */
class ServiceabilityCalculatorTest extends TestCase
{
    use AssertsMoney;
    use HasServiceabilityInput;

    protected function calculator(ServiceabilityInput $input): BaseCalculator
    {
        return new Calculator($input);
    }

    /**
     * @test
     *
     * @dataProvider applicableHemsProvider
     */
    public function it_correctly_identifies_the_applicable_hems(
        int $applicants,
        int $dependants,
        string $relationshipStatus,
        float $hems,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'applicants' => $applicants,
            'dependant_count' => $dependants,
            'relationship_status' => $relationshipStatus,
        ]));

        $this->assertSameAmount($hems, $calculator->applicableHems());
    }

    /**
     * @test
     *
     * @dataProvider applicableNbsHemsProvider
     */
    public function it_correctly_identifies_the_applicable_nbs_split(
        int $dependants,
        int $nbsIncome,
        float $nbsHems,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'applicants' => 1,
            'dependant_count' => $dependants,
            'relationship_status' => 'Partnered',
            'net_monthly_total_income_primary_applicant' => 10000,
            'net_monthly_total_income_non_borrowing_spouse' => $nbsIncome,
        ]));

        $this->assertSameAmount($nbsHems, $calculator->applicableNbsHems());
    }

    /**
     * @test
     *
     * @dataProvider applicableCalculationProvider
     */
    public function it_correctly_identifies_the_applicable_calculation(
        int $applicants,
        string $relationshipStatus,
        string $applicableCalculation,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => 4000,
            'applicants' => $applicants,
            'relationship_status' => $relationshipStatus,
        ]));

        EnumAssertions::assertSameEnum(
            ApplicableCalculation::from($applicableCalculation),
            $calculator->applicableCalculation()
        );
    }

    /** @test */
    public function it_correctly_identifies_applicable_calculation_when_servicing_on_primary_alone(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => 2000,
            'applicants' => 1,
            'relationship_status' => 'Partnered',
        ]));

        EnumAssertions::assertSameEnum(
            ApplicableCalculation::primary(),
            $calculator->applicableCalculation()
        );
    }

    /** @test */
    public function it_correctly_identifies_applicable_calculation_when_not_servicing_on_primary_alone(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => 4000,
            'applicants' => 1,
            'relationship_status' => 'Partnered',
        ]));

        EnumAssertions::assertSameEnum(
            ApplicableCalculation::NBS(),
            $calculator->applicableCalculation()
        );
    }

    /**
     * @test
     *
     * @dataProvider surplusProvider
     */
    public function it_correctly_identifies_the_surplus_amount(
        float $newCommitment,
        int $applicants,
        string $relationshipStatus,
        float $surplus,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => $newCommitment,
            'applicants' => $applicants,
            'relationship_status' => $relationshipStatus,
        ]));

        $this->assertSameAmount($surplus, $calculator->surplus());
    }

    /**
     * @test
     *
     * @dataProvider applicableAccommodationProvider
     */
    public function it_correctly_identifies_the_applicable_accommodation_expense(
        int $applicants,
        string $relationshipStatus,
        float $accommodationExpense,
        float $applicableAccommodationExpense,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'applicants' => $applicants,
            'relationship_status' => $relationshipStatus,
            'accommodation_expense' => $accommodationExpense,
        ]));

        $this->assertSameAmount($applicableAccommodationExpense, $calculator->applicableAccommodationExpense());
    }

    /**
     * @test
     *
     * @dataProvider mortgageBalanceProvider
     */
    public function it_correctly_identifies_mortgage_percentage_as_accommodation_expense(
        float $mortgageBalance,
        float $expectedAmount,
    ): void {
        $calculator = new class($this->serviceabilityInput(['accommodation_expense' => 1000, 'owner_occupied_mortgage_balance' => $mortgageBalance])) extends Calculator
        {
            public function mortgageMultiplier(): string
            {
                return '0.0725';
            }
        };

        $this->assertSameAmount($expectedAmount, $calculator->mortgagePercentage());
        $this->assertSameAmount($expectedAmount, $calculator->applicableAccommodationExpense());
    }

    /**
     * @test
     *
     * @dataProvider dependantAdditionProvider
     */
    public function it_correctly_identifies_applicable_dependant_addition(int $dependants, float $dependantAddition): void
    {
        $calculator = new class($this->serviceabilityInput(['dependant_count' => $dependants])) extends Calculator
        {
            public function dependantAddition(): Money
            {
                return Money::make(130);
            }
        };

        $this->assertSameAmount($dependantAddition, $calculator->applicableDependantAddition());
    }

    /**
     * @test
     *
     * @dataProvider nonBorrowingSpouseWarningProvider
     */
    public function it_determines_non_borrowing_spouse_warning(
        float $newCommitmentMonthlyPayment,
        bool $nonBorrowingSpouseWarning,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => $newCommitmentMonthlyPayment,
            'applicants' => 1,
            'relationship_status' => 'Partnered',
        ]));

        $this->assertSame($nonBorrowingSpouseWarning, $calculator->nonBorrowingSpouseWarning());
    }

    /**
     * @test
     *
     * @dataProvider primaryServiceabilityProvider
     */
    public function it_determines_primary_income_serviceability(
        float $newCommitmentMonthlyPayment,
        bool $serviceability,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => $newCommitmentMonthlyPayment,
        ]));

        $this->assertSame($serviceability, $calculator->serviceable());
        $this->assertSame($serviceability, $calculator->servicesOnPrimaryAlone());
    }

    /**
     * @test
     *
     * @dataProvider jointServiceabilityProvider
     */
    public function it_determines_joint_income_serviceability(
        float $newCommitmentMonthlyPayment,
        bool $serviceability,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => $newCommitmentMonthlyPayment,
            'applicants' => 2,
            'relationship_status' => 'Partnered',
            'net_monthly_total_income_secondary_applicant' => 2000,
        ]));

        $this->assertSame($serviceability, $calculator->serviceable());
        $this->assertSame($serviceability, $calculator->servicesWithJoint());
    }

    /**
     * @test
     *
     * @dataProvider nbsServiceabilityProvider
     */
    public function it_determines_nbs_income_serviceability(
        float $newCommitmentMonthlyPayment,
        bool $serviceability,
    ): void {
        $calculator = $this->calculator($this->serviceabilityInput([
            'new_commitment_monthly_payment' => $newCommitmentMonthlyPayment,
            'applicants' => 1,
            'relationship_status' => 'Partnered',
            'net_monthly_total_income_non_borrowing_spouse' => 2000,
        ]));

        $this->assertSame($serviceability, $calculator->serviceable());
        $this->assertSame($serviceability, $calculator->servicesWithNonBorrowingSpouse());
    }

    /**
     * @test
     *
     * @dataProvider lenderIdentifierProvider
     *
     * @param  class-string<\App\Nodifi\Enum\Serviceability\Calculator\Calculator>  $calculator
     */
    public function it_correctly_identifies_the_lender_from_the_calculator(string $calculator, LenderIdentifier $lender): void
    {
        $calculator = App::make($calculator, [
            'input' => $this->serviceabilityInput(),
        ]);

        EnumAssertions::assertSameEnum($lender, $calculator->lender());
    }

    public static function applicableHemsProvider(): iterable
    {
        yield 'Single, 0 dependants' => [1, 0, 'Single', 1000];
        yield 'Partnered, 0 dependants' => [2, 0, 'Partnered', 1800];
        yield 'NBS, 0 dependants' => [1, 0, 'Partnered', 1800];
        yield 'Single, 1 dependant' => [1, 1, 'Single', 1100];
        yield 'Partnered, 1 dependant' => [2, 1, 'Partnered', 1900];
        yield 'NBS, 1 dependant' => [1, 1, 'Partnered', 1900];
        yield 'Single, 2 dependants' => [1, 2, 'Single', 1200];
        yield 'Partnered, 2 dependants' => [2, 2, 'Partnered', 2000];
        yield 'NBS, 2 dependants' => [1, 2, 'Partnered', 2000];
    }

    public static function applicableNbsHemsProvider(): iterable
    {
        yield '0 dependants, $12,000 NBS income' => [0, 12000, 900]; // Maximum split is 50%
        yield '0 dependants, $5,000 NBS income' => [0, 5000, 900];
        yield '0 dependants, $4,000 NBS income' => [0, 4000, 1080];
        yield '1 dependant, $12,000 NBS income' => [1, 12000, 950]; // Maximum split is 50%
        yield '1 dependant, $5,000 NBS income' => [1, 5000, 950];
        yield '1 dependant, $4,000 NBS income' => [1, 4000, 1140];
        yield '2 dependants, $12,000 NBS income' => [2, 12000, 1000]; // Maximum split is 50%
        yield '2 dependants, $5,000 NBS income' => [2, 5000, 1000];
        yield '2 dependants, $4,000 NBS income' => [2, 4000, 1200];
    }

    public static function applicableCalculationProvider(): iterable
    {
        yield 'Single applicant' => [1, 'Single', 'Primary'];
        yield 'Joint applicants' => [2, 'Partnered', 'Joint'];
        yield 'NBS' => [1, 'Partnered', 'NBS'];
    }

    public static function surplusProvider(): iterable
    {
        yield 'Services on primary' => [2000, 1, 'Single', 1600];
        yield 'Services on joint' => [2000, 2, 'Partnered', 1600];
        yield 'Services on NBS' => [4000, 1, 'Partnered', -400];
    }

    public static function applicableAccommodationProvider(): iterable
    {
        yield 'Single applicant, minimum rent' => [1, 'Single', 800, 1000];
        yield 'Single applicant, accommodation expense' => [1, 'Single', 1200, 1200];
        yield 'Partnered applicant, minimum rent' => [2, 'Partnered', 800, 1250];
        yield 'Partnered applicant, accommodation expense' => [2, 'Partnered', 1300, 1300];
        yield 'NBS applicant, minimum rent' => [1, 'Partnered', 800, 1250];
        yield 'NBS applicant, accommodation expense' => [1, 'Partnered', 1300, 1300];
    }

    public static function dependantAdditionProvider(): iterable
    {
        yield '0 dependants' => [0, 0];
        yield '1 dependants' => [1, 130];
        yield '2 dependants' => [2, 260];
        yield '3 dependants' => [3, 390];
    }

    public static function nonBorrowingSpouseWarningProvider(): iterable
    {
        yield 'NBS warning' => [4000, true];
        yield 'No NBS warning' => [2000, false];
    }

    public static function primaryServiceabilityProvider(): iterable
    {
        yield 'Services on primary alone' => [2000, true];
        yield 'Does not service on primary alone' => [4000, false];
    }

    public static function jointServiceabilityProvider(): iterable
    {
        yield 'Services with joint' => [3599, true];
        yield 'Does not service with joint' => [6000, false];
    }

    public static function nbsServiceabilityProvider(): iterable
    {
        yield 'Services with non borrowing spouse' => [3599, true];
        yield 'Does not service with non borrowing spouse' => [6000, false];
    }

    public static function lenderIdentifierProvider(): iterable
    {
        yield 'ACL' => [Acl::class, LenderIdentifier::acl()];
        yield 'AFS' => [Afs::class, LenderIdentifier::afs()];
        yield 'AMMF' => [Ammf::class, LenderIdentifier::ammf()];
        yield 'Finance1' => [Finance1::class, LenderIdentifier::finance1()];
        yield 'FirstMac' => [FirstMac::class, LenderIdentifier::firstMac()];
        yield 'Gedda' => [Gedda::class, LenderIdentifier::gedda()];
        yield 'GLA' => [Gla::class, LenderIdentifier::gla()];
        yield 'Latitude' => [Latitude::class, LenderIdentifier::latitude()];
        yield 'Liberty' => [Liberty::class, LenderIdentifier::liberty()];
        yield 'Macquarie' => [Macquarie::class, LenderIdentifier::macquarie()];
        yield 'Money3' => [Money3::class, LenderIdentifier::money3()];
        yield 'Money Place' => [MoneyPlace::class, LenderIdentifier::moneyPlace()];
        yield 'Now Finance' => [NowFinance::class, LenderIdentifier::nowFinance()];
        yield 'Pepper' => [Pepper::class, LenderIdentifier::pepper()];
        yield 'Plenti' => [Plenti::class, LenderIdentifier::plenti()];
        yield 'Society One' => [SocietyOne::class, LenderIdentifier::societyOne()];
        yield 'WISR' => [Wisr::class, LenderIdentifier::wisr()];
    }

    public static function mortgageBalanceProvider(): iterable
    {
        yield 'Exact amount' => [600000, 3625];
        yield 'With round off' => [400000, 2416.66];
    }
}

class Calculator extends BaseCalculator
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::macquarie();
    }

    public function applicableHems(): Money
    {
        if ($this->input->relationshipStatus->isSingle()) {
            $base = $this->minimumGeneralLivingIndividual();
        } else {
            $base = $this->minimumGeneralLivingJoint();
        }

        return $base->add(
            $this->applicableDependantAddition()
        );
    }

    public function dependantAddition(): Money
    {
        return Money::make(100);
    }

    public function minimumGeneralLivingIndividual(): Money
    {
        return Money::make(1000);
    }

    public function minimumGeneralLivingJoint(): Money
    {
        return Money::make(1800);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(1250);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(1000);
    }

    public function uncommittedMonthlyIncomePrimary(): Money
    {
        $general = $this->input->relationshipStatus->isSingle()
            ? $this->minimumGeneralLivingIndividual()
            : $this->minimumGeneralLivingJoint();

        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->minus(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $general->add($this->applicableDependantAddition()),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }

    public function uncommittedMonthlyIncomeWithJoint(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->minus(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $this->minimumGeneralLivingJoint()->add($this->applicableDependantAddition()),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }

    public function uncommittedMonthlyIncomeWithNonBorrowingSpouse(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->minus(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $this->minimumGeneralLivingApplicable(),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }
}
