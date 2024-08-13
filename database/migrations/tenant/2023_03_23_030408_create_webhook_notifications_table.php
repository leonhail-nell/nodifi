<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('webhook_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id');
            $table->text('webhook_url');
            $table->json('payload');
            $table->json('headers');
            $table->json('meta');
            $table->json('tags');
            $table->integer('attempt');
            $table->text('response');
            $table->text('error_type')->nullable();
            $table->text('error_message')->nullable();
            $table->string('uuid');
            $table->timestamps();
        });
    }
};
