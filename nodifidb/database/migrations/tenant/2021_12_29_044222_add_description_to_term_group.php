<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescriptionToTermGroup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('terms', function (Blueprint $table) {
            $table->string('description')->after('id')->nullable();
            $table->string('slug')->after('id')->nullable();
            
        });

        Schema::table('term_groups', function (Blueprint $table) {
            $table->string('description')->after('slug')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('term_group', function (Blueprint $table) {
            $table->dropColumn(['description']);
        });
        Schema::table('terms', function (Blueprint $table) {
            $table->dropColumn(['description']);
            $table->dropColumn(['slug']);
        });
    }
}
