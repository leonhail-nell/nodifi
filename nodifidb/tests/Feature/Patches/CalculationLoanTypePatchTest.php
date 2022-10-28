<?php

namespace Tests\Feature\Patches;

use App\Nodifi\Enum\Values\AppLoanType;
use FLX8893CalculationLoanTypePatch;
use Illuminate\Support\Facades\DB;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class CalculationLoanTypePatchTest extends TenantedTestCase
{
    /** @test */
    public function it_will_update_app_loan_type_when_loan_type_is_unsecured()
    {
        // app_loan_type will become Personal Loan
        /** @var \App\Models\Application\Application */
        $app1 = FactoryHelpers::factory('applications')->create();
        DB::table('calculations')->insert([
            'application_id' => $app1->getKey(),
            'app_loan_type'  => 'Consumer Loan',
        ]);

        DB::table('loans')->insert([
            'application_id' => $app1->getKey(),
            'loan_type'  => 'Unsecured',
        ]);

        // app_loan_type will become Personal Loan
        /** @var \App\Models\Application\Application */
        $app2 = FactoryHelpers::factory('applications')->create();
        DB::table('calculations')->insert([
            'application_id' => $app2->getKey(),
            'app_loan_type'  => 'Consumer Loan',
        ]);

        DB::table('loans')->insert([
            'application_id' => $app2->getKey(),
            'loan_type'  => 'Unsecured',
        ]);

        // app_loan_type will become Consumer Asset
        /** @var \App\Models\Application\Application */
        $app3 = FactoryHelpers::factory('applications')->create();
        DB::table('calculations')->insert([
            'application_id' => $app3->getKey(),
            'app_loan_type'  => 'Consumer Loan',
        ]);

        DB::table('loans')->insert([
            'application_id' => $app3->getKey(),
            'loan_type'  => 'Secured',
        ]);

        // this should not be affected with the patch
        /** @var \App\Models\Application\Application */
        $app4 = FactoryHelpers::factory('applications')->create();
        DB::table('calculations')->insert([
            'application_id' => $app4->getKey(),
            'app_loan_type'  => 'Personal Loan',
        ]);

        DB::table('loans')->insert([
            'application_id' => $app4->getKey(),
            'loan_type'  => 'Unsecured',
        ]);

        $this->seed(FLX8893CalculationLoanTypePatch::class);

        EnumAssertions::assertSameEnum(AppLoanType::personalLoan(), $app1->refresh()->calculation->app_loan_type);
        EnumAssertions::assertSameEnum(AppLoanType::personalLoan(), $app2->refresh()->calculation->app_loan_type);
        EnumAssertions::assertSameEnum(AppLoanType::consumerAsset(), $app3->refresh()->calculation->app_loan_type);
        EnumAssertions::assertSameEnum(AppLoanType::personalLoan(), $app4->refresh()->calculation->app_loan_type);
    }
}
