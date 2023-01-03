<?php

use App\Models\Application\Application;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\FactoryHelpers;

class PepperConsumerIndividualNBSTestSeeder extends Seeder
{
    public function run(): void
    {
        Date::setTestNow('2022-12-01');

        /** @var Application $application */
        $application = FactoryHelpers::factory('applications')->state('consumer-non-borrowing-spouse')->create();

        $application->incomes()->current()->update([
            'end_date' => null,
            'estimated_term_in_months' => null,
        ]);

        $address = $application->addresses()->save(
            FactoryHelpers::factory('addresses')->make()
        );

        $occupancy = $application->occupancies()->save(
            FactoryHelpers::factory('occupancies')->state('current')->make()
        );

        $occupancy->address()->associate($address);
        $occupancy->person()->associate($application->people->first());
        $occupancy->save();

        $application->people->first()->update([
            'middle_name' => 'Schuster',
            'mobile_phone' => '0413688492',
            'other_phone' => '0413688492',
            'email' => 'janesmith@emailaddress.com',
            'lender_pepper_purpose' => 'Purchase the asset',
            'lender_pepper_term_suit' => 'Want the maximum amount of time with the minimum repayment',
            'lender_pepper_term_suit_details' => 'Test Details',
            'lender_pepper_foreseeable_change' => 1,
            'lender_pepper_change_expected' => 'Extended unpaid leave (e.g. study or parental leave)',
            'lender_pepper_loan_repayment_after_change' => 'foreseeable Changes details',
            'lender_pepper_increase_loan_amount' => 1,
            'lender_pepper_is_balloon_payment' => 1,
            'lender_pepper_balloon_payment' => 'Payout',
            'lender_pepper_reduced_payment' => 'Reduced Repayments',
            'lender_pepper_detailed_reason_for_refinance' => 'Details of refinancing',
            'lender_pepper_is_planning_to_retire' => 1,
            'lender_pepper_is_planning_to_retire' => 1,
            'lender_pepper_response' => 'Other',
            'lender_pepper_details' => 'Repayment details after retirement',
            'lender_pepper_residency' => 'Citizen',
            'lender_pepper_relationship' => 'Spouse',
            'other_first_name' => 'Johnny',
            'other_middle_name' => 'Wayne',
            'other_last_name' => 'Smith',
        ]);

        $address = $application->addresses()->save(
            FactoryHelpers::factory('addresses')->make()
        );

        $occupancy = $application->occupancies()->save(
            FactoryHelpers::factory('occupancies')->state('current')->make()
        );

        $occupancy->address()->associate($address);
        $occupancy->person()->associate($application->people->last());
        $occupancy->save();

        $application->people->last()->update([
            'middle_name' => 'Jacobi',
            'mobile_phone' => '0413688492',
            'other_phone' => '0413688492',
            'email' => 'johnsmith@emailaddress.com',
            'lender_pepper_purpose' => 'Purchase the asset',
            'lender_pepper_term_suit' => 'Want the maximum amount of time with the minimum repayment',
            'lender_pepper_term_suit_details' => 'Test Details',
            'lender_pepper_foreseeable_change' => 1,
            'lender_pepper_change_expected' => 'Extended unpaid leave (e.g. study or parental leave)',
            'lender_pepper_loan_repayment_after_change' => 'foreseeable Changes details',
            'lender_pepper_increase_loan_amount' => 1,
            'lender_pepper_is_balloon_payment' => 1,
            'lender_pepper_balloon_payment' => 'Payout',
            'lender_pepper_reduced_payment' => 'Reduced Repayments',
            'lender_pepper_detailed_reason_for_refinance' => 'Details of refinancing',
            'lender_pepper_is_planning_to_retire' => 1,
            'lender_pepper_is_planning_to_retire' => 1,
            'lender_pepper_response' => 'Other',
            'lender_pepper_details' => 'Repayment details after retirement',
            'lender_pepper_residency' => 'Citizen',
            'lender_pepper_relationship' => 'Spouse',
            'other_first_name' => 'Johnny',
            'other_middle_name' => 'Wayne',
            'other_last_name' => 'Smith',
        ]);
    }
}
