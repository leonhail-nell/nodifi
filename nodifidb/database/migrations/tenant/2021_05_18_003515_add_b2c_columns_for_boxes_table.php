<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddB2cColumnsForBoxesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boxes', function (Blueprint $table) {
            $table->string('b2c_iframe_url', 255)->after('iframe_url')->nullable();
            $table->string('b2c_token', 255)->after('iframe_url')->nullable();
            $table->bigInteger('b2c_folder')->after('iframe_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('boxes', function (Blueprint $table) {
            $table->dropColumn(['b2c_folder', 'b2c_token', 'b2c_iframe_url']);
        });
    }
}
