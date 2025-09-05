<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('insights_interaction_message_feedback', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('insights_interaction_message_id');
            $table->string('rating');
            $table->text('comment')->nullable();
            $table->timestampsTz();

            $table->foreign('user_id', 'fk_feedback_user')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('insights_interaction_message_id', 'fk_feedback_message')
                ->references('id')
                ->on('insights_interaction_messages')
                ->onDelete('cascade');

            $table->unique(['user_id', 'insights_interaction_message_id'], 'unique_user_message_feedback');
        });
    }
};
