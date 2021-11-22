<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTmdFieldsInBids extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->string('tmd_client_fit')->after('file_url')->nullable();
            $table->string('tmd_client_recommendation_reason')->after('tmd_client_fit')->nullable();
            $table->text('tmd_client_recommendation_reason_other')->after('tmd_client_recommendation_reason')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->dropColumn(['tmd_client_fit', 'tmd_client_recommendation_reason', 'tmd_client_recommendation_reason_other']);
        });
    }
}
