<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Enum\Values\Form;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LeadTest extends TenantedTestCase
{

    /** @test 
     * @dataProvider leadLoanTypeProvider
    */
    public function it_correctly_identifies_the_loan_type(
        ?string $loanType,
        ?string $forBusinessPurposes,
        string $expected
    ) {
        $this->assertSame($expected, FactoryHelpers::factory('leads')->make([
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

    /** @test 
     * @dataProvider referralTypeProvider
    */
    public function it_correctly_identifies_the_referral_type(
        ?string $form,
        $hybrid_tnf,
        string $expected
    ) {

        $application = FactoryHelpers::factory('applications')->create([
            'hybrid_tnf' => $hybrid_tnf
        ]);

        $application->leads()->save(
            FactoryHelpers::factory('leads')->make([
                'form' => $form
            ])
        );

        $this->assertSame($expected, $application->leads->first()->salesforce_referral_type);
      
    }

    public function referralTypeProvider(): array
    {
        return [
            'Hybrid' => ['Scenario', 1, 'Hybrid'],
            'Tick n Flick' => ['Tick n Flick', null, 'Tick n Flick'],
            'Co-Pilot' => ['', null, 'Co-Pilot'],
            'Empty state' => [null, null, 'Co-Pilot'],
            'Empty hybrid' => [null, 1, 'Hybrid'],
            'Empty Co-Pilot' => [null, 0, 'Co-Pilot'],
        ];
    }


    /** @test 
    */
    public function it_identifies_lead_forms()
    {
        FactoryHelpers::factory('leads')->state('tick-n-flick')->create();

        EnumAssertions::assertSameEnumValue(
            Form::tickNFlick(),
            Resources::getModel('leads')->form(Form::tickNFlick())->first()->form
        );
    }

    /** @test */
    public function it_handles_empty_form_state()
    {
        $lead = FactoryHelpers::factory('leads')->create([
            'form' => null,
        ]);

        $this->assertSame(1, Resources::getModel('leads')->form($lead->form)->count());
    }
}