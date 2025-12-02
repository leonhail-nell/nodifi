<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_interactions', function (Blueprint $table) {
            $table->integer('number_of_retrieval_results')
                ->nullable()
                ->default(null)
                ->after('task_prompt');
        });
    }
};
