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
            $table->string('status')->nullable()->after('dataset_id');
            $table->dateTimeTz('inference_started_at')->nullable()->after('finished_at');
            $table->dateTimeTz('inference_finished_at')->nullable()->after('inference_started_at');
            $table->dateTimeTz('evaluation_started_at')->nullable()->after('inference_finished_at');
            $table->dateTimeTz('evaluation_finished_at')->nullable()->after('evaluation_started_at');
        });
    }
};
