<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingQuoteFieldsFromNodInLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->double('requested_broker_fee', 10)->after('personal_loan_reason')->nullable();
            $table->decimal('requested_writing_rate', 4, 2)->after('requested_broker_fee')->nullable();
            $table->decimal('customer_discount_rate', 4, 2)->after('requested_writing_rate')->nullable();
            $table->text('quoted_results')->after('customer_discount_rate')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['requested_broker_fee', 'requested_writing_rate', 'customer_discount_rate', 'quoted_results']);
        });
    }
}
