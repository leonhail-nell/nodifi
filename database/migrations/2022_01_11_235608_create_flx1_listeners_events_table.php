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
        Schema::create('flx1_listeners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('listenerable_id');
            $table->string('listenerable_type', 50);
            $table->bigInteger('event_id')->nullable();
            $table->bigInteger('method_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flx1_listeners');
    }
};
