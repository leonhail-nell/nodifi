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
            $table->date('passport_issue_date')->nullable()->after('passport_expiry');
            $table->string('passport_country_of_issue')->nullable()->after('passport_issue_date');
            $table->date('medicare_expiry')->nullable()->after('medicare_number');
            $table->string('medicare_colour_of_card')->nullable()->after('medicare_expiry');
            $table->renameColumn('position_on_card', 'medicare_position_on_card')->nullable()->after('medicare_colour_of_card');
        });
    }
}
