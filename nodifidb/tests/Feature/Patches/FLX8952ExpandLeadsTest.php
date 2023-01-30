<?php

namespace Tests\Feature\Patches;

use App\Models\Application\Lead;
use FLX8952ExpandLeads;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class FLX8952ExpandLeadsTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider loanTypeProvider
     */
    public function it_expands_lead_record_correctly(string $loanType, string $financialBusinessPurpose, string $expected)
    {
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Lead $lead */
        $lead = $application->leads()->save(
            FactoryHelpers::factory('leads')->state('tick-n-flick')->make([
                'application_type' => null,
                'loan_type' => $loanType,
                'finance_for_business_purposes' => $financialBusinessPurpose,
                'expanded' => null,
            ])
        );

        $this->seed(FLX8952ExpandLeads::class);

        tap($lead->refresh(), function (Lead $lead) use ($expected) {
            $this->assertSame($lead->application_type, $expected);
            $this->assertSame(1, $lead->expanded);
        });
    }

    /** @test */
    public function it_gets_last_90_application_records()
    {
        Date::setTestNow('2022-08-29');

        $application = FactoryHelpers::factory('applications')->create();

        $application->forceFill([
            'created_at' => Carbon::now()->subDays(90)->format('Y-m-d'),
        ])->save();

        /** @var \App\Models\Application\Lead $lead */
        $lead = $application->leads()->save(
            FactoryHelpers::factory('leads')->state('tick-n-flick')->make([
                'expanded' => null,
            ])
        );

        $this->seed(FLX8952ExpandLeads::class);

        tap($lead->refresh(), function (Lead $lead) {
            $this->assertSame(1, $lead->expanded);
        });

        $this->assertSame('2022-05-31', $application->created_at->format('Y-m-d'));
    }

    public function loanTypeProvider(): iterable
    {
        yield 'Asset Finance loan type and No FBP' => ['Asset Finance', 'No', 'Consumer - Individual'];
        yield 'Asset Finance loan type and Yes FBP' => ['Asset Finance', 'Yes', 'Commercial - Sole Trader'];
        yield 'Unsecured loan type and No FBP' => ['Unsecured', 'No', 'Consumer - Individual'];
        yield 'Unsecured loan type and Yes FBP' => ['Unsecured', 'Yes', 'Commercial - Sole Trader'];
    }
}
