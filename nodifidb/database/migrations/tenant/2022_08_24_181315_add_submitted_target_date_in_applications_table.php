<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubmittedTargetDateInApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->date('submitted_to_assister_date')->after('closed_date')->nullable();
            $table->date('submitted_to_lender_date')->after('closed_date')->nullable();
        });
    }
}
