<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LeadType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

class LeadTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider leadLoanTypeProvider
     */
    public function it_correctly_identifies_the_loan_type(
        ?string $loanType,
        ?string $forBusinessPurposes,
        string $expected
    ) {
        $this->assertSame($expected, factory(Lead::class)->make([
            'loan_type' => $loanType,
            'finance_for_business_purposes' => $forBusinessPurposes,
        ])->salesforce_loan_type);
    }

    public function leadLoanTypeProvider(): array
    {
        return [
            'Asset Finance with Business' => ['Asset Finance', 'Yes', 'Asset Finance'],
            'Asset Finance without Business' => ['Asset Finance', 'No', 'Asset Finance'],
            'Property Finance' => ['Property Finance', 'No', 'Property Finance'],
            'Unsecured with Business' => ['Unsecured', 'Yes', 'Business Funding'],
            'Unsecured without Business' => ['Unsecured', 'No', 'Unsecured Personal Loan'],
            'Novated Lease' => ['Novated Lease', 'No', 'Novated Lease'],
            'Empty state' => [null, null, 'Unsecured Personal Loan'],
            'Empty loan type with business' => [null, 'Yes', 'Business Funding'],
            'Empty loan type without business' => [null, 'No', 'Unsecured Personal Loan'],
        ];
    }

    /** @test */
    public function it_identifies_lead_forms()
    {
        factory(Lead::class)->state('tick-n-flick')->create();

        EnumAssertions::assertSameEnum(
            Form::tickNFlick(),
            Lead::form(Form::tickNFlick())->first()->form
        );
    }

    /** @test */
    public function it_handles_empty_form_state()
    {
        $lead = factory(Lead::class)->create([
            'form' => null,
        ]);

        $this->assertSame(1, Resources::getModel('leads')->form($lead->form)->count());
    }

    /**
     * @test
     *
     * @dataProvider leadOpportunityLoanTypeProvider
     */
    public function it_correctly_identifies_the_opportunity_loan_type(
        ?string $loanType,
        ?string $forBusinessPurposes,
        string $expected
    ) {
        $this->assertSame($expected, factory(Lead::class)->make([
            'loan_type' => $loanType,
            'finance_for_business_purposes' => $forBusinessPurposes,
        ])->salesforce_opp_loan_type);
    }

    public function leadOpportunityLoanTypeProvider(): array
    {
        return [
            'Asset Finance with Business' => ['Asset Finance', 'Yes', 'Commercial - Asset'],
            'Asset Finance without Business' => ['Asset Finance', 'No', 'Consumer - Asset'],
            'Unsecured with Business' => ['Unsecured', 'Yes', 'Commercial - Business Funding'],
            'Unsecured without Business' => ['Unsecured', 'No', 'Consumer - Personal Loan'],
            'Novated Lease' => ['Novated Lease', 'No', 'Novated Lease'],
            'Empty state' => [null, null, 'Consumer - Asset'],
            'Empty loan type with business' => [null, 'Yes', 'Consumer - Asset'],
            'Empty loan type without business' => [null, 'No', 'Consumer - Asset'],
        ];
    }

    /** @test */
    public function it_identifies_qualified_lead_type()
    {
        $lead = Lead::make([
            'lead_type' => LeadType::qualified(),
        ]);

        $this->assertTrue($lead->lead_type->isQualified());
        $this->assertFalse($lead->lead_type->isBadCredit());
    }

    /** @test */
    public function it_identifies_bad_credit_lead_type()
    {
        $lead = Lead::make([
            'lead_type' => LeadType::badCredit(),
        ]);

        $this->assertFalse($lead->lead_type->isQualified());
        $this->assertTrue($lead->lead_type->isBadCredit());
    }

    /**
     * @test
     *
     * @dataProvider leadTypeProvider
     */
    public function it_correctly_identifies_the_lead_type(
        ?string $leadType,
        ?string $actual
    ) {
        $lead = factory(Lead::class)->create([
            'lead_type' => $actual,
        ]);

        EnumAssertions::assertSameEnum(LeadType::$leadType(), $lead->lead_type);
    }

    public function leadTypeProvider(): iterable
    {
        yield 'Qualified' => ['qualified', 'Qualified'];
        yield 'Bad Credit' => ['badCredit', 'Bad Credit'];
    }
}
