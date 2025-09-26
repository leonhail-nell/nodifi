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
            $table
                ->boolean('pinned')
                ->nullable()
                ->after('task_prompt');

            $table
                ->text('title')
                ->nullable()
                ->after('knowledge_base');
        });
    }
};
