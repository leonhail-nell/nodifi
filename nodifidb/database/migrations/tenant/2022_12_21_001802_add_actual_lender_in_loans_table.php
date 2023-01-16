<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActualLenderInLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('actual_lender')->nullable()->after('actual_total_amount_financed');

            $table->foreign('actual_lender')->references('slug')->on('lenders');
        });
    }
}
