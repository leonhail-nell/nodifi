<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCanBypassColumnFlx1StepsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('flx1_steps', function (Blueprint $table) {
            $table->tinyInteger('can_bypass')->after('icon')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flx1_flows', function (Blueprint $table) {
            $table->dropColumn(['can_bypass']);
        });
    }
}
