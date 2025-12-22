<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_evaluations_evaluator_results', function (Blueprint $table) {
            $table->unsignedBigInteger('trace_run_id')->nullable()->after('example_id');
            $table
                ->foreign('trace_run_id')
                ->references('id')
                ->on('insights_trace_runs')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->dropColumn('input_data');
        });
    }
};
