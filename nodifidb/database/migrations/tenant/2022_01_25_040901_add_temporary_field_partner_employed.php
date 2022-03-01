<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTemporaryFieldPartnerEmployed extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aux_plenti_incomes', function (Blueprint $table) {
            $table->tinyInteger('partner_employed')->after('occupation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('aux_plenti_incomes', function (Blueprint $table) {
            $table->dropColumn(['partner_employed']);
        });
    }
}
