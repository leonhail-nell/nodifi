<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActualFieldsToLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('actual_lender_reference')->after('actual_writing_rate')->nullable();
            $table->string('other_lender_name')->after('actual_lender_reference')->nullable();
            $table->double('actual_partner_split')->after('other_lender_name')->nullable();
            $table->double('actual_total_amount_financed')->after('actual_partner_split')->nullable();
        });
    }
}
