<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePeopleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('people', function(Blueprint $table) {
            $table->date('passport_issue_date')->nullable();
            $table->date('medicare_expiry')->nullable();
            $table->string('country_of_issue')->nullable();
            $table->string('colour_of_card')->nullable();
        });
    }
}
