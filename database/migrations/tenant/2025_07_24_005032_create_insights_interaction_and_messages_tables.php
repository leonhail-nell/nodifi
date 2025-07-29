<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('insights_interactions', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('user_id');
            $table->string('llm_model');
            $table->string('knowledge_base');
            $table->string('session_id')->nullable()->unique();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('user_id', 'insights_interactions_to_users')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('insights_interaction_messages', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('interaction_id');
            $table->string('role');
            $table->text('content');
            $table->jsonb('request')->nullable();
            $table->jsonb('response')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('interaction_id', 'insights_interaction_messages_to_insights_interactions')
                ->references('id')
                ->on('insights_interactions')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
