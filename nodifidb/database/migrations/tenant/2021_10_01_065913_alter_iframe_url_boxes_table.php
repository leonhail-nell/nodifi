<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterIframeUrlBoxesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('boxes', function (Blueprint $table) {

            $table->text('iframe_url')->change();
            $table->text('b2c_iframe_url')->change();
            $table->text('b2c_token')->change();
            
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

            $table->dropColumn(['iframe_url', 'b2c_iframe_url', 'b2c_token']);

        });
    }
}
