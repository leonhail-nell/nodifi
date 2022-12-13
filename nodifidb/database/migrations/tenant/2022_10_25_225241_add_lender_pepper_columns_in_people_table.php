<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLenderPepperColumnsInPeopleTable extends Migration
{
    public function up()
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('lender_pepper_residency')->after('lender_plenti_forsee_repayment')->nullable();
            $table->string('lender_pepper_purpose')->after('lender_pepper_residency')->nullable();
            $table->string('lender_pepper_term_suit')->after('lender_pepper_purpose')->nullable();
            $table->string('lender_pepper_term_suit_details')->after('lender_pepper_term_suit')->nullable();
            $table->json('lender_pepper_loan_looking_for')->after('lender_pepper_term_suit_details')->nullable();
            $table->boolean('lender_pepper_foreseeable_change')->default(0)->after('lender_pepper_loan_looking_for');
            $table->string('lender_pepper_change_expected')->after('lender_pepper_foreseeable_change')->nullable();
            $table->string('lender_pepper_loan_repayment_after_change')->after('lender_pepper_change_expected')->nullable();
            $table->boolean('lender_pepper_increase_loan_amount')->default(0)->after('lender_pepper_loan_repayment_after_change');
            $table->boolean('lender_pepper_is_balloon_payment')->default(0)->after('lender_pepper_increase_loan_amount');
            $table->string('lender_pepper_balloon_payment')->after('lender_pepper_is_balloon_payment')->nullable();
            $table->string('lender_pepper_reduced_payment')->after('lender_pepper_balloon_payment')->nullable();
            $table->string('lender_pepper_detailed_reason_for_refinance')->after('lender_pepper_reduced_payment')->nullable();
            $table->boolean('lender_pepper_is_planning_to_retire')->default(0)->after('lender_pepper_detailed_reason_for_refinance');
            $table->string('lender_pepper_response')->after('lender_pepper_is_planning_to_retire')->nullable();
            $table->string('lender_pepper_details')->after('lender_pepper_response')->nullable();
            $table->string('lender_pepper_relationship')->after('lender_pepper_details')->nullable();
            $table->string('other_first_name')->after('first_name')->nullable();
            $table->string('other_middle_name')->after('middle_name')->nullable();
            $table->string('other_last_name')->after('last_name')->nullable();
        });
    }
}
