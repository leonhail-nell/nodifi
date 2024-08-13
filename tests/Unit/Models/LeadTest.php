<?php

declare(strict_types=1);

use App\Lodata\Models as Lodata;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LeadType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

/**
 * @dataProvider leadLoanTypeProvider
 */
it('correctly identifies the loan type', function (
    ?string $loanType,
    ?string $forBusinessPurposes,
    string $expected,
): void {
    $this->assertSame($expected, Lead::factory()->make([
        'loan_type' => $loanType,
        'finance_for_business_purposes' => $forBusinessPurposes,
    ])->salesforce_loan_type);
})->with('leadLoanTypeProvider');

it('identifies lead forms', function (): void {
    Lead::factory()->tickNFlick()->create();

    EnumAssertions::assertSameEnum(
        Form::tickNFlick(),
        Lead::form(Form::tickNFlick())->first()->form
    );
});

it('handles empty form state', function (): void {
    $lead = Lead::factory()->create([
        'form' => null,
    ]);

    $this->assertDatabaseCount(Lead::form($lead->form), 1);
});

it('correctly identifies the opportunity loan type', function (
    ?string $loanType,
    ?string $forBusinessPurposes,
    string $expected,
): void {
    $this->assertSame($expected, Lead::factory()->make([
        'loan_type' => $loanType,
        'finance_for_business_purposes' => $forBusinessPurposes,
    ])->salesforce_opp_loan_type);
})->with('leadOpportunityLoanTypeProvider');

it('identifies qualified lead type', function (): void {
    $lead = Lead::make([
        'lead_type' => LeadType::qualified(),
    ]);

    $this->assertTrue($lead->lead_type->isQualified());
    $this->assertFalse($lead->lead_type->isBadCredit());
});

it('identifies bad credit lead type', function (): void {
    $lead = Lead::make([
        'lead_type' => LeadType::badCredit(),
    ]);

    $this->assertFalse($lead->lead_type->isQualified());
    $this->assertTrue($lead->lead_type->isBadCredit());
});

it('correctly identifies the lead type', function (
    ?string $leadType,
    ?string $actual,
): void {
    $lead = Lead::factory()->create([
        'lead_type' => $actual,
    ]);

    EnumAssertions::assertSameEnum(LeadType::$leadType(), $lead->lead_type);
})->with('leadTypeProvider');

it('sets the lead form is using the odata model', function () {
    expect(Lodata\Lead::create())->form->toBe(Form::nodifiCRM());
});

dataset('leadOpportunityLoanTypeProvider', function () {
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
});

dataset('leadLoanTypeProvider', function () {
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
});

dataset('leadTypeProvider', function () {
    yield 'Qualified' => ['qualified', 'Qualified'];

    yield 'Bad Credit' => ['badCredit', 'Bad Credit'];
});
