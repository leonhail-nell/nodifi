<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('insights_interaction_prompts', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement()->primary();
            $table->string('insight');
            $table->string('name');
            $table->integer('version')->default(1);
            $table->text('prompt');
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->unique(['insight', 'name', 'version', 'deleted_at'], 'insights_interaction_prompts_unique');
        });

        Schema::table('insights_interactions', function (Blueprint $table) {
            $table
                ->unsignedBigInteger('insights_interaction_prompt_id')
                ->nullable()
                ->after('user_id');

            $table
                ->string('insight')
                ->after('insights_interaction_prompt_id');

            $table
                ->foreign('insights_interaction_prompt_id', 'insights_interaction_to_insights_interaction_prompts')
                ->references('id')
                ->on('insights_interaction_prompts')
                ->nullOnDelete()
                ->nullOnDelete();
        });
    }
};
