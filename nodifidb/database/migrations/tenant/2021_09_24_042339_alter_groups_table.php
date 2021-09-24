<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class AlterGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->increments('id')->change();
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->unsignedInteger('organisation_id')->change();

            $table->foreign('organisation_id')->references('id')->on('organisations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->integer('id')->change();
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->integer('organisation_id')->change();

            $table->foreign('organisation_id')->references('id')->on('organisations')->onDelete('cascade');
        });
    }
}
