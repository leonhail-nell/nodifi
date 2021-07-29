<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOllFlowsNewFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('purchase_known')->after('kind_id')->nullable();
        });

        Schema::table('occupancies', function (Blueprint $table) {
            $table->string('residential_category')->after('residential_situation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['purchase_known']);
        });

        Schema::table('occupancies', function (Blueprint $table) {
            $table->dropColumn(['residential_category']);
        });
    }
}
