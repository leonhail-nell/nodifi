<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_interaction_messages', function (Blueprint $table) {
            $table->after('content', function (Blueprint $table) {
                $table->unsignedInteger('input_token_count')->nullable();
                $table->unsignedInteger('output_token_count')->nullable();
            });
        });
    }
};
