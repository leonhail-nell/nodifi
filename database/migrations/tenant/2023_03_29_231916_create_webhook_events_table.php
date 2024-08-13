<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('event_webhook_subscription', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id');
            $table->foreignId('webhook_subscription_id');
            $table->timestamps();
        });
    }
};
