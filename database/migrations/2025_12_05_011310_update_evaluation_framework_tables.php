<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_evaluations_turns', function (Blueprint $table) {
            $table->text('query')->nullable()->after('turn_number');
            $table->text('expected_answer')->nullable()->after('query');
            $table->dropColumn('input');
            $table->dropColumn('expected_output');
        });

        Schema::table('insights_evaluations_runs', function (Blueprint $table) {
            $table->json('evaluators')->nullable()->change()->after('dataset_id');
            $table->json('config')->nullable()->after('evaluators');
            $table->dropColumn('config_json');
            $table->dropColumn('system');
        });

        Schema::table('insights_trace_runs', function (Blueprint $table) {
            $table->dropForeign(['example_id']);
            $table->dropColumn('example_id');
        });

        Schema::table('insights_evaluations_examples', function (Blueprint $table) {
            $table->json('config')->nullable()->after('name');
        });
    }
};
