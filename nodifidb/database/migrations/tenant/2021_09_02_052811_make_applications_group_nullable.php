<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MakeApplicationsGroupNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedInteger('group_id')->nullable()->change();
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::table('applications', function (Blueprint $table) {
            $table->unsignedInteger('group_id')->nullable(false)->change();
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
