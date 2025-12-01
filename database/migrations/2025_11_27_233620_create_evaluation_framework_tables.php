<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('insights_evaluations_datasets', function (Blueprint $table) {
            $table->id('id');
            $table->string('name');
            $table->integer('version');
            $table->text('description')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('insights_evaluations_examples', function (Blueprint $table) {
            $table->id('id');
            $table->string('name');
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('insights_evaluations_datasets_examples', function (Blueprint $table) {
            $table->unsignedBigInteger('dataset_id');
            $table->unsignedBigInteger('example_id');

            $table
                ->foreign('dataset_id')
                ->references('id')
                ->on('insights_evaluations_datasets')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreign('example_id')
                ->references('id')
                ->on('insights_evaluations_examples')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(['dataset_id', 'example_id'], 'dataset_example_unique');
        });

        Schema::create('insights_evaluations_turns', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('example_id');
            $table->integer('turn_number');
            $table->text('input');
            $table->text('expected_output');
            $table->timestampsTz();
            $table->softDeletesTz();

            $table
                ->foreign('example_id')
                ->references('id')
                ->on('insights_evaluations_examples')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('insights_evaluations_runs', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('dataset_id');
            $table->string('system');
            $table->jsonb('evaluators');
            $table->json('config_json');
            $table->dateTimeTz('started_at')->nullable();
            $table->dateTimeTz('finished_at')->nullable();
            $table->timestampsTz();

            $table
                ->foreign('dataset_id')
                ->references('id')
                ->on('insights_evaluations_datasets')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('insights_evaluations_evaluator_results', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('evaluation_run_id');
            $table->unsignedBigInteger('example_id');
            $table->string('evaluator');
            $table->float('score_value');
            $table->string('score_name');
            $table->text('generated_output');
            $table->dateTimeTz('started_at')->nullable();
            $table->dateTimeTz('finished_at')->nullable();
            $table->timestampsTz();

            $table
                ->foreign('evaluation_run_id')
                ->references('id')
                ->on('insights_evaluations_runs')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('example_id')
                ->references('id')
                ->on('insights_evaluations_examples')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::create('insights_trace_runs', function (Blueprint $table) {
            $table->id('id');
            $table->unsignedBigInteger('evaluation_run_id');
            $table->unsignedBigInteger('example_id');
            $table->unsignedBigInteger('turn_id');
            $table->string('step_type');
            $table->text('input_data');
            $table->text('output_data');
            $table->dateTimeTz('started_at')->nullable();
            $table->dateTimeTz('finished_at')->nullable();
            $table->timestampsTz();

            $table
                ->foreign('evaluation_run_id')
                ->references('id')
                ->on('insights_evaluations_runs')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('example_id')
                ->references('id')
                ->on('insights_evaluations_examples')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('turn_id')
                ->references('id')
                ->on('insights_evaluations_turns')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
