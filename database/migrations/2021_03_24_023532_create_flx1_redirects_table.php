<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('flx1_redirects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('flow_id')->nullable();
            $table->string('on_complete_flow')->nullable();
            $table->string('on_request_completed_flow')->nullable();
            $table->timestamps();

            $table->foreign('flow_id')->references('id')->on('flx1_flows')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flx1_redirects', function (Blueprint $table) {
            $table->dropForeign(['flow_id']);
        });

        Schema::dropIfExists('flx1_redirects');
    }
};
