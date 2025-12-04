<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_evaluations_runs', function (Blueprint $table) {
            $table->dateTimeTz('started_at', 6)->nullable()->change();
            $table->dateTimeTz('finished_at', 6)->nullable()->change();
        });

        Schema::table('insights_evaluations_evaluator_results', function (Blueprint $table) {
            $table->dateTimeTz('started_at', 6)->nullable()->change();
            $table->dateTimeTz('finished_at', 6)->nullable()->change();
        });

        Schema::table('insights_trace_runs', function (Blueprint $table) {
            // New column
            $table->unsignedBigInteger('interaction_message_id')->nullable()->after('turn_id');
            $table
                ->foreign('interaction_message_id')
                ->references('id')
                ->on('insights_interaction_messages')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            // Update existing columns
            $table->jsonb('input_data')->nullable()->change();
            $table->jsonb('output_data')->nullable()->change();
            $table->dateTimeTz('started_at', 6)->nullable()->change();
            $table->dateTimeTz('finished_at', 6)->nullable()->change();
            $table->unsignedBigInteger('evaluation_run_id')->nullable()->change();
            $table->unsignedBigInteger('example_id')->nullable()->change();
            $table->unsignedBigInteger('turn_id')->nullable()->change();
        });
    }
};
